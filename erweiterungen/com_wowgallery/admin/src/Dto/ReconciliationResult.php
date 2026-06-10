<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Dto;

defined('_JEXEC') or die;

class ReconciliationResult
{
	/**
	 * @var array<array{filename: string, type: string}>
	 */
	private array $newJobs = [];

	/**
	 * @var array<array{filename: string, type: string}>
	 */
	private array $updateJobs = [];

	/**
	 * @var int[]
	 */
	private array $removedImageIds = [];

	public function addNewJob(string $filename): void
	{
		$this->newJobs[] = ['filename' => $filename, 'type' => 'insert'];
	}

	public function addUpdateJob(string $filename): void
	{
		$this->updateJobs[] = ['filename' => $filename, 'type' => 'update'];
	}

	public function addRemovedImageId(int $id): void
	{
		$this->removedImageIds[] = $id;
	}

	public function getNewJobs(): array
	{
		return $this->newJobs;
	}

	public function getUpdateJobs(): array
	{
		return $this->updateJobs;
	}

	public function getRemovedImageIds(): array
	{
		return $this->removedImageIds;
	}
}
