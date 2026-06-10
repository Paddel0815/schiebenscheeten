<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Dto;

defined('_JEXEC') or die;

class ScannedFileInfo
{
	public string $filename;
	public string $extension;
	public int $mtime;
	public int $size;

	public function __construct(string $filename, string $extension, int $mtime, int $size)
	{
		$this->filename = $filename;
		$this->extension = $extension;
		$this->mtime = $mtime;
		$this->size = $size;
	}
}
