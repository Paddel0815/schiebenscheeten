<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class AlbumsModel extends BaseDatabaseModel
{
	private \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\AlbumRepository $repository;

	public function __construct($config = [])
	{
		parent::__construct($config);
		$this->repository = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\AlbumRepository($this->getDatabase());
	}

	public function getItems(): array
	{
		return $this->repository->getItems();
	}

	public function getAlbum(int $id): ?object
	{
		return $this->repository->getAlbum($id);
	}

	public function getImages(int $albumId): array
	{
		return $this->repository->getImages($albumId);
	}

	public function getParentOptions(int $excludeId = 0): array
	{
		return $this->repository->getParentOptions($excludeId);
	}

	public function saveAlbum(array $data): bool
	{
		$dto = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Dto\AlbumDto($data);
		$userId = (int) Factory::getApplication()->getIdentity()->id;
		return $this->repository->saveAlbum($dto, $userId);
	}

	public function deleteAlbum(int $id): bool
	{
		$deletionService = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ImageDeletionService($this->getDatabase(), $this->repository);
		return $deletionService->deleteAlbum($id);
	}

	public function saveImages(array $imagesData): bool
	{
		return $this->repository->saveImagesBatch($imagesData);
	}

	public function publishImages(array $ids, int $state): bool
	{
		return $this->repository->publishImages($ids, $state);
	}

	public function deleteImages(array $ids, int $albumId): bool
	{
		$deletionService = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ImageDeletionService($this->getDatabase(), $this->repository);
		return $deletionService->deleteImages($ids, $albumId);
	}
}
