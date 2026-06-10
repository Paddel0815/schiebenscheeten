<?php

namespace ITServiceHarpstedt\Component\WowGallery\Site\Repository;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

class DerivativeRepository
{
	private DatabaseInterface $db;

	public function __construct(DatabaseInterface $db = null)
	{
		$this->db = $db ?: Factory::getContainer()->get(DatabaseInterface::class);
	}

	public function getDerivativesByImageId(int $imageId): array
	{
		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_derivatives'))
			->where($this->db->quoteName('image_id') . ' = ' . (int) $imageId);

		$this->db->setQuery($query);
		return $this->db->loadObjectList('variant_type') ?: [];
	}

	public function getReadyDerivativesByImageId(int $imageId): array
	{
		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_derivatives'))
			->where($this->db->quoteName('image_id') . ' = ' . (int) $imageId)
			->where($this->db->quoteName('status') . ' = ' . $this->db->quote('ready'));

		$this->db->setQuery($query);
		return $this->db->loadObjectList('variant_type') ?: [];
	}

	public function getDerivativesForImages(array $imageIds): array
	{
		if (empty($imageIds)) {
			return [];
		}

		$ids = array_map('intval', $imageIds);

		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_derivatives'))
			->whereIn($this->db->quoteName('image_id'), $ids);

		$this->db->setQuery($query);
		$rows = $this->db->loadObjectList();
		
		$result = [];
		foreach ($rows as $row) {
			if (!isset($result[$row->image_id])) {
				$result[$row->image_id] = [];
			}
			$result[$row->image_id][$row->variant_type] = $row;
		}

		return $result;
	}

	public function getReadyDerivativesForImages(array $imageIds): array
	{
		if (empty($imageIds)) {
			return [];
		}

		$ids = array_map('intval', $imageIds);

		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_derivatives'))
			->whereIn($this->db->quoteName('image_id'), $ids)
			->where($this->db->quoteName('status') . ' = ' . $this->db->quote('ready'));

		$this->db->setQuery($query);
		$rows = $this->db->loadObjectList();
		
		$result = [];
		foreach ($rows as $row) {
			if (!isset($result[$row->image_id])) {
				$result[$row->image_id] = [];
			}
			$result[$row->image_id][$row->variant_type] = $row;
		}

		return $result;
	}

	public function saveDerivative(object $derivative): void
	{
		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		
		if (empty($derivative->id)) {
			$derivative->created_at = $now;
			$derivative->updated_at = $now;
			if ($derivative->status === 'ready') {
				$derivative->generated_at = $now;
			}
			$this->db->insertObject('#__wowgallery_derivatives', $derivative, 'id');
		} else {
			$derivative->updated_at = $now;
			if ($derivative->status === 'ready' && empty($derivative->generated_at)) {
				$derivative->generated_at = $now;
			}
			$this->db->updateObject('#__wowgallery_derivatives', $derivative, 'id');
		}
	}

	public function markDerivativesStale(int $imageId, string $newHash): void
	{
		$query = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_derivatives'))
			->set($this->db->quoteName('status') . ' = ' . $this->db->quote('stale'))
			->where($this->db->quoteName('image_id') . ' = ' . (int) $imageId)
			->where($this->db->quoteName('source_hash') . ' != ' . $this->db->quote($newHash));

		$this->db->setQuery($query)->execute();
	}
}

