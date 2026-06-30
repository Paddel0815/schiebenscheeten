<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\View\Rottedit;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;

\defined('_JEXEC') or die;

/**
 * Rottedit HtmlView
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
	 *
	 * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
	 *
	 * @return  mixed  A string if successful, otherwise an Error object.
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

		// Security Check: Is the user a webmaster for this Rott?
		$user = Factory::getUser();
		$app  = Factory::getApplication();
		$id   = (int) (isset($this->item['id']) ? $this->item['id'] : $app->input->getInt('id', 0));
		
		if ($user->guest) {
			$app->enqueueMessage('Bitte loggen Sie sich ein.', 'error');
			$app->redirect('index.php?option=com_users&view=login');
		}

		$db    = Factory::getContainer()->get('DatabaseDriver');
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($db->quoteName('rott_id') . ' = ' . $id);
		
		$db->setQuery($query);
		$isWebmaster = (int) $db->loadResult();

		if ($isWebmaster === 0) {
			$app->enqueueMessage('Sie haben keine Berechtigung, die Inhalte dieses Rotts zu bearbeiten.', 'error');
			$app->redirect('index.php?option=com_schiebenscheeten&view=rott&id=' . $id);
		}

		$this->prepareDocument();

		return parent::display($tpl);
	}

	/**
	 * Prepares the document.
	 */
	protected function prepareDocument()
	{
		$app   = Factory::getApplication();
		$menus = $app->getMenu();
		$title = null;

		$menu = $menus->getActive();

		if ($menu)
		{
			$this->params->def('page_heading', $this->params->get('page_title', $menu->title));
			$title = $this->params->get('page_title', $menu->title);
		}

		if (empty($title))
		{
			$title = 'Rott Inhalte bearbeiten - Harpstedter Bürgerschützen';
		}

		$this->document->setTitle($title);
	}
}
