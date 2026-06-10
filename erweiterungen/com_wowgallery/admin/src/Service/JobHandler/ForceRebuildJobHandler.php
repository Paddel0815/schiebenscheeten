<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;

class ForceRebuildJobHandler implements JobHandlerInterface
{
	private DatabaseInterface $db;
	private SyncQueueRepository $queueRepo;

	public function __construct(DatabaseInterface $db, SyncQueueRepository $queueRepo)
	{
		$this->db = $db;
		$this->queueRepo = $queueRepo;
	}

	public function canHandle(string $jobType): bool
	{
		return $jobType === 'force_rebuild';
	}

	public function handle(object $job, object $album, object $settings, string $format, int $ordering): void
	{
		$albumId = (int) $job->album_id;

		// Phase 3: Instead of physical delete, mark derivatives as stale
		$query = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_derivatives', 'd'))
			->innerJoin($this->db->quoteName('#__wowgallery_images', 'i') . ' ON ' . $this->db->quoteName('d.image_id') . ' = ' . $this->db->quoteName('i.id'))
			->set($this->db->quoteName('d.status') . ' = ' . $this->db->quote('stale'))
			->where($this->db->quoteName('i.album_id') . ' = ' . $albumId);
		
		$this->db->setQuery($query)->execute();

		// Queue update jobs for all images
		$query = $this->db->getQuery(true)
			->select('filename')
			->from($this->db->quoteName('#__wowgallery_images'))
			->where($this->db->quoteName('album_id') . ' = ' . $albumId);
		
		$this->db->setQuery($query);
		$images = $this->db->loadObjectList();

		if (!empty($images)) {
			$jobs = array_map(function($img) {
				return ['filename' => $img->filename, 'type' => 'update'];
			}, $images);
			$this->queueRepo->addJobsBatchExtended($albumId, $jobs);
		}
	}
}
