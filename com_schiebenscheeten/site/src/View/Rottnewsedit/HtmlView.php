<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\View\Rottnewsedit;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;

\defined('_JEXEC') or die;

/**
 * Rottnewsedit HtmlView
 */
class HtmlView extends BaseHtmlView
{
	/**
	 * The form object.
	 *
	 * @var    \Joomla\CMS\Form\Form
	 */
	public $form;

	/**
	 * The item data.
	 *
	 * @var    array
	 */
	public $item;

	/**
	 * Execute and display a template script.
	 */
	public function display($tpl = null)
	{
		// Get data from the model
		$this->form = $this->get('Form');
		$this->item = $this->get('Data');

		// Check for errors
		if (\count($errors = $this->get('Errors')))
		{
			throw new \Exception(implode("\n", $errors), 500);
		}

		// Security Check
		$user   = Factory::getUser();
		$app    = Factory::getApplication();
		$rottId = (int) (isset($this->item['rott_id']) ? $this->item['rott_id'] : $app->input->getInt('rott_id', 0));
		
		if ($user->guest) {
			$app->enqueueMessage('Bitte loggen Sie sich ein.', 'error');
			$app->redirect('index.php?option=com_users&view=login');
		}

		if ($rottId === 0) {
			$app->enqueueMessage('Kein Rott angegeben.', 'error');
			$app->redirect('index.php?option=com_schiebenscheeten&view=start');
		}

		$db    = Factory::getContainer()->get('DatabaseDriver');
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($db->quoteName('rott_id') . ' = ' . $rottId);
		
		$db->setQuery($query);
		$isWebmaster = (int) $db->loadResult();

		if ($isWebmaster === 0) {
			$app->enqueueMessage('Sie haben keine Berechtigung, News für dieses Rott zu verfassen.', 'error');
			$app->redirect('index.php?option=com_schiebenscheeten&view=rott&id=' . $rottId);
		}

		// Get Rott Title for display
		$query = $db->getQuery(true)
			->select('title')
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('id') . ' = ' . $rottId);
		$db->setQuery($query);
		$this->rottTitle = $db->loadResult();

		$this->prepareDocument();

		return parent::display($tpl);
	}

	/**
	 * Prepares the document.
	 */
	protected function prepareDocument()
	{
		$title = 'News / Termin anlegen - Harpstedter Bürgerschützen';
		$this->document->setTitle($title);
	}
}
