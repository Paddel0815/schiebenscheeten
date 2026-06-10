<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler;

defined('_JEXEC') or die;

interface JobHandlerInterface
{
	public function canHandle(string $jobType): bool;
	
	public function handle(object $job, object $album, object $settings, string $format, int $ordering): void;
}
