<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;

class OfficerboardController extends BaseController
{
	public function saveBoard(): void
	{
		$this->handle('saveBoard', 'Offizierskorps gespeichert.');
	}

	public function exportCsv(): void
	{
		$model = $this->getModel('Officerboard', 'Administrator');
		$data = $model->getData();

		ob_end_clean();
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename="offizierskorps.csv"');
		
		$out = fopen('php://output', 'w');
		fputs($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
		
		fputcsv($out, ['Bereich', 'Rangfolge', 'Rott', 'Nachname', 'Vorname', 'Dienstgrad'], ';');
		
		foreach ($data['officers'] as $officer) {
			fputcsv($out, [
				'Offizierskorps',
				$officer->officer_order,
				$officer->rott_title,
				$officer->lastname,
				$officer->firstname,
				$officer->officer_rank_title
			], ';');
		}

		foreach ($data['corporals'] as $corporal) {
			fputcsv($out, [
				'Korporalschaft',
				'',
				$corporal->rott_title,
				$corporal->lastname,
				$corporal->firstname,
				'Korporal'
			], ';');
		}
		
		fclose($out);
		Factory::getApplication()->close();
	}

	public function promote(): void
	{
		$this->handle('promote', 'Offizier befördert.');
	}

	public function promoteRank(): void
	{
		$this->handle('promoteRank', 'Dienstgrad erfolgreich befördert.');
	}

	public function retire(): void
	{
		$this->handle('retire', 'Offizier verabschiedet.');
	}

	public function promoteKorporal(): void
	{
		$this->handle('promoteKorporal', 'Korporal ernannt.');
	}

	public function retireKorporal(): void
	{
		$this->handle('retireKorporal', 'Korporal verabschiedet.');
	}

	private function handle(string $method, string $successMessage): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Officerboard', 'Administrator');
		$data = $this->input->post->getArray();

		try {
			$model->{$method}($data);
			$this->setMessage($successMessage);
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->redirectBack($data);
	}

	private function redirectBack(array $data): void
	{
		$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=officerboard', false));
	}
}
