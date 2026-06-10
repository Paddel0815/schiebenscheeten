<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ExifService;

class ProcessImageJobHandler implements JobHandlerInterface
{
	private DatabaseInterface $db;
	private ThumbnailService $thumbService;

	public function __construct(DatabaseInterface $db, ThumbnailService $thumbService)
	{
		$this->db = $db;
		$this->thumbService = $thumbService;
	}

	public function canHandle(string $jobType): bool
	{
		return in_array($jobType, ['insert', 'update', 'process_image'], true);
	}

	public function handle(object $job, object $album, object $settings, string $format, int $ordering): void
	{
		$albumId = (int) $job->album_id;
		$payload = json_decode($job->payload, true);
		$filename = $payload['filename'] ?? null;

		if (!$filename) {
			throw new \Exception('Filename missing in job payload');
		}

		$folderPath = rtrim($album->folder_path, '/\\');
		$absPath = JPATH_ROOT . '/' . ltrim($folderPath, '/');
		$fullPath = $absPath . '/' . $filename;

		if (!is_file($fullPath)) {
			throw new \Exception('File not found on disk: ' . $fullPath);
		}

		// Read Image Info
		$width = 0;
		$height = 0;
		$filesize = @filesize($fullPath) ?: 0;
		$sourceHash = md5_file($fullPath) ?: null;

		$mime_type = null;
		$isVideo = false;
		$ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

		if (in_array($ext, ['mp4', 'webm'], true)) {
			$isVideo = true;
			$mime_type = 'video/' . $ext;
		} else {
			$info = @getimagesize($fullPath);
			if ($info !== false) {
				$width = (int) $info[0];
				$height = (int) $info[1];
				$mime_type = $info['mime'] ?? null;
			}
		}

		$exif = ExifService::read($fullPath);
		$baseName = pathinfo($filename, PATHINFO_FILENAME);
		$title = ucfirst(trim(str_replace(['_', '-'], ' ', $baseName)));
		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');

		$jobType = $job->job_type ?? 'insert';
		$newId = 0;

		if ($jobType === 'insert' || $jobType === 'process_image') {
			// Actually check if it exists first, just to be completely safe against race conditions
			$query = $this->db->getQuery(true)
				->select('id')
				->from($this->db->quoteName('#__wowgallery_images'))
				->where($this->db->quoteName('album_id') . ' = ' . (int) $albumId)
				->where($this->db->quoteName('filename') . ' = ' . $this->db->quote($filename));
			
			$this->db->setQuery($query);
			$existingId = (int) $this->db->loadResult();

			if ($existingId > 0) {
				$jobType = 'update';
			}
		}

		if ($jobType === 'insert' || $jobType === 'process_image') {
			$record = (object) [
				'album_id'         => $albumId,
				'filename'         => $filename,
				'title'            => $title,
				'description'      => '',
				'width'            => $width,
				'height'           => $height,
				'filesize'         => $filesize,
				'source_hash'      => $sourceHash,
				'sync_status'      => 'ok',
				'mime_type'        => $mime_type,
				'exif_date_taken'  => $exif['date_taken'],
				'exif_camera'      => $exif['camera'],
				'exif_orientation' => $exif['orientation'],
				'ordering'         => $ordering,
				'published'        => 1,
				'created'          => $now,
				'modified'         => $now,
			];

			$this->db->insertObject('#__wowgallery_images', $record, 'id');
			$newId = $this->db->insertid();
		} elseif ($jobType === 'update') {
			$query = $this->db->getQuery(true)
				->select('id')
				->from($this->db->quoteName('#__wowgallery_images'))
				->where($this->db->quoteName('album_id') . ' = ' . (int) $albumId)
				->where($this->db->quoteName('filename') . ' = ' . $this->db->quote($filename));
			
			$this->db->setQuery($query);
			$existingId = (int) $this->db->loadResult();
			
			if ($existingId > 0) {
				$record = (object) [
					'id'               => $existingId,
					'width'            => $width,
					'height'           => $height,
					'filesize'         => $filesize,
					'source_hash'      => $sourceHash,
					'sync_status'      => 'ok',
					'mime_type'        => $mime_type,
					'exif_date_taken'  => $exif['date_taken'],
					'exif_camera'      => $exif['camera'],
					'exif_orientation' => $exif['orientation'],
					'modified'         => $now,
				];
				$this->db->updateObject('#__wowgallery_images', $record, 'id');
				$newId = $existingId;
			}
		}

		if ($newId > 0 && !$isVideo) {
			// Generate Thumbnails
			$this->thumbService->generate($fullPath, $albumId, $filename, $exif['orientation'], $format, $settings);
		}
	}
}
