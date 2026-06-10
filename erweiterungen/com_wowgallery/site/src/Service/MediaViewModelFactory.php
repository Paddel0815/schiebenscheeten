<?php

namespace ITServiceHarpstedt\Component\WowGallery\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Site\Repository\DerivativeRepository;
use ITServiceHarpstedt\Component\WowGallery\Site\ViewModel\MediaViewModel;

class MediaViewModelFactory
{
	private MediaDerivativeResolver $resolver;

	public function __construct(?MediaDerivativeResolver $resolver = null)
	{
		if ($resolver === null) {
			$db = Factory::getContainer()->get(DatabaseInterface::class);
			$repo = new DerivativeRepository($db);
			$this->resolver = new MediaDerivativeResolver($repo);
		} else {
			$this->resolver = $resolver;
		}
	}

	/**
	 * Create MediaViewModels for a list of images.
	 *
	 * @param array $images
	 * @param object $settings
	 * @param bool $isProtected
	 * @return MediaViewModel[]
	 */
	public function createFromImages(array $images, object $settings, bool $isProtected = false): array
	{
		return $this->resolver->resolveForImages($images, $settings, $isProtected);
	}

	/**
	 * Create MediaViewModel for a single image.
	 *
	 * @param object $image
	 * @param object $settings
	 * @param bool $isProtected
	 * @return MediaViewModel
	 */
	public function createFromImage(object $image, object $settings, bool $isProtected = false): MediaViewModel
	{
		return $this->resolver->resolveForImage($image, $settings, $isProtected);
	}
}

