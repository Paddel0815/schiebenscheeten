<?php

namespace ITServiceHarpstedt\Component\WowGallery\Site\Service;

defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Site\Repository\DerivativeRepository;
use ITServiceHarpstedt\Component\WowGallery\Site\ViewModel\MediaViewModel;

class MediaDerivativeResolver
{
	private DerivativeRepository $repo;

	public function __construct(DerivativeRepository $repo)
	{
		$this->repo = $repo;
	}

	/**
	 * @param array $images Array of image objects from DB
	 * @param object $settings Global/Album settings
	 * @param bool $isProtected
	 * @return MediaViewModel[]
	 */
	public function resolveForImages(array $images, object $settings, bool $isProtected = false): array
	{
		if (empty($images)) {
			return [];
		}

		$imageIds = array_column($images, 'id');
		$derivativesMap = $this->repo->getReadyDerivativesForImages($imageIds);

		$viewModels = [];
		foreach ($images as $img) {
			$derivs = $derivativesMap[$img->id] ?? [];
			$viewModels[] = new MediaViewModel($img, $derivs, $settings, $isProtected);
		}

		return $viewModels;
	}

	public function resolveForImage(object $image, object $settings, bool $isProtected = false): MediaViewModel
	{
		$derivs = $this->repo->getReadyDerivativesByImageId((int) $image->id);
		return new MediaViewModel($image, $derivs, $settings, $isProtected);
	}
}
