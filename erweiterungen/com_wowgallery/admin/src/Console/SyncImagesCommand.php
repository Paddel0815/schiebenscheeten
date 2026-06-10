<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Console;

defined('_JEXEC') or die;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ExifService;
use Symfony\Component\Console\Input\InputOption;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\SettingsResolver;

class SyncImagesCommand extends Command
{
	/**
	 * The default command name
	 *
	 * @var string
	 */
	protected static $defaultName = 'wowgallery:sync';

	/**
	 * @var DatabaseInterface
	 */
	private $db;

	/**
	 * @var SyncQueueRepository
	 */
	private $queueRepo;

	/**
	 * @var ThumbnailService
	 */
	private $thumbService;

	public function __construct(DatabaseInterface $db, ThumbnailService $thumbService, SyncQueueRepository $queueRepo)
	{
		parent::__construct();
		$this->db = $db;
		$this->thumbService = $thumbService;
		$this->queueRepo = $queueRepo;
	}

	/**
	 * Configures the current command.
	 */
	protected function configure(): void
	{
		$this->setDescription('Processes the pending image synchronization queue in batches.')
			->setHelp('This command processes pending images in the wowgallery sync queue and generates thumbnails.')
			->addOption('max-time', null, InputOption::VALUE_OPTIONAL, 'Maximum execution time in seconds', 55);
	}

	/**
	 * Executes the current command.
	 */
	protected function execute(InputInterface $input, OutputInterface $output): int
	{
		$startTime = time();
		$maxTime = (int) $input->getOption('max-time');
		$io = new SymfonyStyle($input, $output);
		$io->title('WowGallery Sync Processor');

		$params = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
		$limit = (int) $params->get('sync_batch_size', 50);

		// Fetch up to $limit pending jobs
		$jobs = $this->queueRepo->getPendingJobs($limit);

		if (empty($jobs)) {
			$io->success('No pending jobs found.');
			return Command::SUCCESS;
		}

		$io->writeln(sprintf('Processing %d jobs...', count($jobs)));

		// Pre-load parameters
		$params = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
		$format = $params->get('param_image_format', 'jpg');

		$processedCount = 0;
		$errorCount = 0;
		
		$albumCache = [];
		$settingsCache = [];
		$orderingCache = [];

		foreach ($jobs as $job) {
			if ((time() - $startTime) >= $maxTime) {
				$io->warning(sprintf('Max execution time of %d seconds reached. Stopping early.', $maxTime));
				break;
			}

			$this->queueRepo->updateJobStatus($job->id, 'processing');
			$albumId = (int) $job->album_id;

			try {
				if (!isset($albumCache[$albumId])) {
					$albumCache[$albumId] = $this->loadAlbum($albumId);
					if (!$albumCache[$albumId]) {
						throw new \Exception('Album not found.');
					}
					$orderingCache[$albumId] = $this->getMaxOrdering($albumId) + 1;
					// Cache settings to avoid redundant queries
					$settingsCache[$albumId] = SettingsResolver::resolve($albumCache[$albumId]);
				} else {
					$orderingCache[$albumId]++;
				}

                $io->writeln(sprintf('Processing job %d (Type: %s, Album: %d)', $job->id, $job->job_type, $albumId));
				$albumFormat = $settingsCache[$albumId]->param_image_format ?? $format;
				$this->processJob($job, $albumFormat, $albumCache[$albumId], $settingsCache[$albumId], $orderingCache[$albumId]);
				$this->queueRepo->updateJobStatus($job->id, 'completed');
				$processedCount++;
			} catch (\Exception $e) {
				$this->queueRepo->updateJobStatus($job->id, 'error', $e->getMessage());
				$io->error(sprintf('Error processing job ID %d: %s', $job->id, $e->getMessage()));
				$errorCount++;
			}

			if (function_exists('gc_collect_cycles')) {
				gc_collect_cycles();
			}
		}

		if ($errorCount > 0) {
			$io->warning(sprintf('Finished with %d successes and %d errors.', $processedCount, $errorCount));
		} else {
			$io->success(sprintf('Successfully processed %d jobs.', $processedCount));
		}

		return Command::SUCCESS;
	}

	private function loadAlbum(int $albumId): ?object
	{
		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_albums'))
			->where($this->db->quoteName('id') . ' = :albumId')
			->bind(':albumId', $albumId);
		$this->db->setQuery($query);
		return $this->db->loadObject();
	}

	private function getMaxOrdering(int $albumId): int
	{
		$query = $this->db->getQuery(true)
			->select('MAX(' . $this->db->quoteName('ordering') . ')')
			->from($this->db->quoteName('#__wowgallery_images'))
			->where($this->db->quoteName('album_id') . ' = :albumId')
			->bind(':albumId', $albumId);
		$this->db->setQuery($query);
		return (int) $this->db->loadResult();
	}

	private function processJob($job, string $format, object $album, object $settings, int $ordering): void
	{
		$jobType = $job->job_type ?? 'insert';
		
		$handlers = [
			new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler\ForceRebuildJobHandler($this->db, $this->queueRepo),
			new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler\SyncAlbumJobHandler($this->db, \Joomla\CMS\Factory::getContainer()->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService::class)),
			new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler\SmartAlbumJobHandler($this->db, $this->queueRepo, new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SmartAlbumSyncService($this->db)),
			new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler\ProcessImageJobHandler($this->db, $this->thumbService)
		];

		foreach ($handlers as $handler) {
			if ($handler->canHandle($jobType)) {
				$handler->handle($job, $album, $settings, $format, $ordering);
				return;
			}
		}

		throw new \Exception('No handler found for job_type: ' . $jobType);
	}

