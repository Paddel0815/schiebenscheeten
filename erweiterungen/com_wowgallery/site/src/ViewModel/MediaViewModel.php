<?php

namespace ITServiceHarpstedt\Component\WowGallery\Site\ViewModel;

defined('_JEXEC') or die;

use Joomla\CMS\Uri\Uri;

class MediaViewModel
{
	private object $image;
	private array $derivatives; // variant_type => derivative object
	private object $settings;
	private string $siteUrl;
	private bool $isProtected;

	public function __construct(object $image, array $derivatives, object $settings, bool $isProtected = false)
	{
		$this->image = $image;
		$this->derivatives = $derivatives;
		$this->settings = $settings;
		$this->siteUrl = Uri::root();
		$this->isProtected = $isProtected;
	}

	public function getId(): int
	{
		return (int) $this->image->id;
	}

	public function getAlbumId(): int
	{
		return (int) $this->image->album_id;
	}

	public function getFilename(): string
	{
		return $this->image->filename;
	}

	public function getTitle(): string
	{
		return $this->image->title ?: $this->image->filename;
	}

	public function getDescription(): string
	{
		return $this->image->description ?? '';
	}

	public function isVideo(): bool
	{
		return str_starts_with($this->image->mime_type ?? '', 'video/');
	}

	public function isImage(): bool
	{
		return str_starts_with($this->image->mime_type ?? '', 'image/');
	}

	public function getOriginalUrl(): string
	{
		// Original is usually in the folder_path, but MediaDerivativeResolver might inject the base path
		// For now we assume standard joomla media URL structure if not provided
		if (!empty($this->image->folder_path)) {
			return $this->siteUrl . ltrim($this->image->folder_path, '/') . '/' . $this->image->filename;
		}
		// Fallback for smart albums: we need the folder path of the album it belongs to
		return $this->siteUrl . 'index.php?option=com_wowgallery&task=album.original&id=' . $this->image->id;
	}

	public function getPreviewUrl(string $size = 'm', string $format = 'jpg'): string
	{
		if ($this->isVideo()) {
			$variantType = 'poster';
			$match = null;
			foreach ($this->derivatives as $vType => $deriv) {
				if ($vType === $variantType && $deriv->status === 'ready') {
					$match = $deriv;
					break;
				}
			}
			
			if ($match) {
				return $this->siteUrl . ltrim($match->file_path, '/');
			}

			return $this->siteUrl . 'media/com_wowgallery/images/video_placeholder.png';
		}

		$variantType = 'thumb_' . $size;
		
		// Look for format specific variant if format is not jpg
		$searchFormat = $format;
		
		// Filter available derivatives
		$match = null;
		foreach ($this->derivatives as $vType => $deriv) {
			if ($vType === $variantType && $deriv->format === $searchFormat && $deriv->status === 'ready') {
				$match = $deriv;
				break;
			}
		}

		// Fallback to jpg if specific format is missing
		if (!$match && $searchFormat !== 'jpg') {
			foreach ($this->derivatives as $vType => $deriv) {
				if ($vType === $variantType && $deriv->format === 'jpg' && $deriv->status === 'ready') {
					$match = $deriv;
					break;
				}
			}
		}

		if ($match) {
			if ($this->isProtected) {
				return $this->siteUrl . 'index.php?option=com_wowgallery&task=image.serve&album_id=' . $this->getAlbumId() . '&f=' . urlencode($this->getFilename()) . '&s=' . $size . '&ext=' . $searchFormat;
			}
			return $this->siteUrl . ltrim($match->file_path, '/');
		}

		// NO ON-THE-FLY GENERATION
		// If derivative doesn't exist, return a generic placeholder that signals "Generating..."
		return $this->siteUrl . 'media/com_wowgallery/images/generating_placeholder.png';
	}

	public function getSrcset(string $size = 'm', string $format = 'jpg'): string
	{
		if ($this->isVideo()) {
			return '';
		}

		$url = $this->getPreviewUrl($size, $format);
		
		// Simplistic srcset for now (1x, 2x). We could pull multiple derivatives (e.g. thumb_m and thumb_l for 2x).
		// For now we just return the 1x URL.
		return $url . ' 1x';
	}

	public function getWidth(): ?int
	{
		return $this->image->width;
	}

	public function getHeight(): ?int
	{
		return $this->image->height;
	}

	public function getAspectRatio(): float
	{
		$w = $this->getWidth() ?: 800;
		$h = $this->getHeight() ?: 600;
		return $w / $h;
	}

	public function getTags(): array
	{
		return isset($this->image->tags) ? explode(',', $this->image->tags) : [];
	}

	public function getTagsString(): string
	{
		return implode(',', $this->getTags());
	}
}
