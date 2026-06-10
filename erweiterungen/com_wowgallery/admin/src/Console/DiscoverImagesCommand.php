<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Console;

defined('_JEXEC') or die;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService;

class DiscoverImagesCommand extends Command
{
	protected static $defaultName = 'wowgallery:discover';

	private DatabaseInterface $db;
	private SyncService $syncService;

	public function __construct(DatabaseInterface $db, SyncService $syncService)
	{
		parent::__construct();
		$this->db = $db;
		$this->syncService = $syncService;
	}

	protected function configure(): void
	{
		$this->setDescription('Discovers new or changed images in the album folders and adds them to the sync queue.')
			->setHelp('This command processes the folders and adds jobs to the queue. It does not generate thumbnails.')
			->addOption('album-id', null, InputOption::VALUE_OPTIONAL, 'Limit discovery to a specific album ID');
	}

	protected function execute(InputInterface $input, OutputInterface $output): int
	{
		$io = new SymfonyStyle($input, $output);
		$io->title('WowGallery - Discover Images');

		$albumId = $input->getOption('album-id');

		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__wowgallery_albums'))
			->where($this->db->quoteName('published') . ' = 1')
			->where($this->db->quoteName('folder_path') . ' IS NOT NULL');

		if ($albumId !== null) {
			$query->where($this->db->quoteName('id') . ' = ' . (int) $albumId);
		}

		$this->db->setQuery($query);
		$albums = $this->db->loadObjectList();

		if (empty($albums)) {
			$io->warning('No published albums found with a valid folder_path.');
			return Command::SUCCESS;
		}

		$totalJobsQueued = 0;

		foreach ($albums as $album) {
			try {
				$newJobs = $this->syncService->sync($album, $this->db, false);
				$totalJobsQueued += $newJobs;
				$io->text("Album ID {$album->id}: Queued {$newJobs} jobs.");
			} catch (\Exception $e) {
				$io->error("Error discovering Album ID {$album->id}: " . $e->getMessage());
			}
		}

		$io->success("Discovery complete! {$totalJobsQueued} items queued. Run wowgallery:sync to process them.");

		return Command::SUCCESS;
	}
}
