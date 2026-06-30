<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\View\Rottwebmaster;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;

\defined('_JEXEC') or die;

/**
 * Rottwebmaster HtmlView
 */
class HtmlView extends BaseHtmlView
{
	/**
	 * Array of entries.
	 *
	 * @var    array
	 */
	public $items;

	/**
	 * Rott details.
	 *
	 * @var    object
	 */
	public $rott;

	/**
	 * Execute and display a template script.
	 */
	public function display($tpl = null)
	{
		$app  = Factory::getApplication();
		$user = Factory::getUser();
		
		if ($user->guest) {
			$app->enqueueMessage('Bitte loggen Sie sich ein.', 'error');
			$app->redirect('index.php?option=com_users&view=login');
		}

		$db = Factory::getContainer()->get('DatabaseDriver');

		// Find the Rott ID for this user
		$query = $db->getQuery(true)
			->select('rott_id')
			->from($db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($db->quoteName('user_id') . ' = ' . (int) $user->id);
		$db->setQuery($query);
		$rottId = (int) $db->loadResult();

		if ($rottId === 0) {
			$app->enqueueMessage('Sie sind keinem Rott als Webmaster zugewiesen.', 'error');
			$app->redirect('index.php?option=com_schiebenscheeten&view=start');
		}

		// Load Rott details
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('id') . ' = ' . $rottId);
		$db->setQuery($query);
		$this->rott = $db->loadObject();

		// Load entries for this Rott
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_feed'))
			->where($db->quoteName('rott_id') . ' = ' . $rottId)
			->order($db->quoteName('created_at') . ' DESC');
		$db->setQuery($query);
		$this->items = $db->loadObjectList();

		$this->prepareDocument();

		return parent::display($tpl);
	}

	/**
	 * Prepares the document.
	 */
	protected function prepareDocument()
	{
		$this->document->setTitle('Webmaster Zentrale - ' . $this->rott->title);
	}
}
