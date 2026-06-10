<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Repository;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

class AlbumRepository
{
	private DatabaseInterface $db;

	public function __construct(DatabaseInterface $db = null)
	{
		$this->db = $db ?: Factory::getContainer()->get(DatabaseInterface::class);
	}

	public function getItems(): array
	{
		$query = $this->db->getQuery(true);

		$query->select([
			'a.*',
			$this->db->quoteName('p.title', 'parent_title'),
		])
			->from($this->db->quoteName('#__wowgallery_albums', 'a'))
			->join('LEFT', $this->db->quoteName('#__wowgallery_albums', 'p') . ' ON ' . $this->db->quoteName('a.parent_id') . ' = ' . $this->db->quoteName('p.id'))
			->order([
				'CASE WHEN ' . $this->db->quoteName('a.parent_id') . ' IS NULL THEN 0 ELSE 1 END ASC',
				$this->db->quoteName('p.ordering') . ' ASC',
				$this->db->quoteName('a.parent_id') . ' ASC',
				$this->db->quoteName('a.ordering') . ' ASC',
			]);

		$this->db->setQuery($query);
		return $this->db->loadObjectList() ?: [];
	}

	public function getAlbum(int $id): ?object
	{
		$query = $this->db->getQuery(true);

		$query->select('a.*')
			->from($this->db->quoteName('#__wowgallery_albums', 'a'))
			->where($this->db->quoteName('a.id') . ' = ' . (int) $id);

		$this->db->setQuery($query);
		return $this->db->loadObject() ?: null;
	}

	public function getImages(int $albumId): array
	{
		$query = $this->db->getQuery(true);

		$query->select('*')
			->from($this->db->quoteName('#__wowgallery_images'))
			->where($this->db->quoteName('album_id') . ' = ' . (int) $albumId)
			->order($this->db->quoteName('ordering') . ' ASC');

		$this->db->setQuery($query);
		return $this->db->loadObjectList() ?: [];
	}

	public function getParentOptions(int $excludeId = 0): array
	{
		$query = $this->db->getQuery(true);

		$query->select([$this->db->quoteName('id'), $this->db->quoteName('title')])
			->from($this->db->quoteName('#__wowgallery_albums'))
			->order($this->db->quoteName('title') . ' ASC');

		if ($excludeId > 0) {
			$query->where($this->db->quoteName('id') . ' != ' . (int) $excludeId);
		}

		$this->db->setQuery($query);
		return $this->db->loadObjectList() ?: [];
	}

	public function publishImages(array $ids, int $state): bool
	{
		if (empty($ids)) {
			return true;
		}

		$query = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_images'))
			->set($this->db->quoteName('published') . ' = ' . (int) $state)
			->whereIn($this->db->quoteName('id'), array_map('intval', $ids));

		$this->db->setQuery($query);
		return $this->db->execute();
	}

	public function saveImagesBatch(array $imagesData): bool
	{
		if (empty($imagesData)) {
			return true;
		}

		$casesTitle = [];
		$casesPublished = [];
		$casesOrdering = [];
		$validIds = [];

		foreach ($imagesData as $id => $data) {
			$id = (int) $id;
			if ($id <= 0) continue;

			$title     = isset($data['title']) ? $this->db->quote($data['title']) : "''";
			$published = isset($data['published']) ? 1 : 0;
			$ordering  = isset($data['ordering']) && $data['ordering'] !== '' ? max(1, (int) $data['ordering']) : 1;

			$casesTitle[] = "WHEN $id THEN $title";
			$casesPublished[] = "WHEN $id THEN $published";
			$casesOrdering[] = "WHEN $id THEN $ordering";
			$validIds[] = $id;
		}

		if (empty($validIds)) {
			return true;
		}

		$idList = implode(',', $validIds);
		
		$query = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_images'))
			->set($this->db->quoteName('title') . ' = CASE ' . $this->db->quoteName('id') . ' ' . implode(' ', $casesTitle) . ' END')
			->set($this->db->quoteName('published') . ' = CASE ' . $this->db->quoteName('id') . ' ' . implode(' ', $casesPublished) . ' END')
			->set($this->db->quoteName('ordering') . ' = CASE ' . $this->db->quoteName('id') . ' ' . implode(' ', $casesOrdering) . ' END')
			->where($this->db->quoteName('id') . ' IN (' . $idList . ')');

		$this->db->transactionStart();
		try {
			$this->db->setQuery($query);
			$result = $this->db->execute();
			$this->db->transactionCommit();
			return $result;
		} catch (\Throwable $e) {
			$this->db->transactionRollback();
			Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
			return false;
		}
	}
	
	public function saveAlbum(\ITServiceHarpstedt\Component\WowGallery\Administrator\Dto\AlbumDto $dto, int $userId): bool
	{
		$data = $dto->toArray();
		
		$policyService = \Joomla\CMS\Factory::getContainer()->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\AlbumPolicyService::class);
		if (!$policyService) {
			$policyService = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\AlbumPolicyService();
		}
		$data = $policyService->applyPolicies($data, $dto->id <= 0);

		try {
			if ($dto->id > 0) {
				$data['modified'] = Factory::getDate()->toSql();
				$data['modified_by'] = $userId;
				return $this->db->updateObject('#__wowgallery_albums', (object)$data, 'id');
			} else {
				$data['created'] = Factory::getDate()->toSql();
				$data['created_by'] = $userId;
				return $this->db->insertObject('#__wowgallery_albums', (object)$data, 'id');
			}
		} catch (\Exception $e) {
			Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
			return false;
		}
	}
}

