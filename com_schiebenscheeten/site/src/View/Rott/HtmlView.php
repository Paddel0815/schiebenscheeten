<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\View\Rott;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;

\defined('_JEXEC') or die;

/**
 * Rott HtmlView
 */
class HtmlView extends BaseHtmlView
{
	/**
	 * The Rott object.
	 *
	 * @var    object
	 */
	public $item;

	/**
	 * Array of officers.
	 *
	 * @var    array
	 */
	public $officers;

	/**
	 * Array of kings.
	 *
	 * @var    array
	 */
	public $kings;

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
		$this->item     = $this->get('Item');
		$this->officers = $this->get('Officers');
		$this->kings    = $this->get('Kings');

		// Check for errors
		if (\count($errors = $this->get('Errors')))
		{
			throw new \Exception(implode("\n", $errors), 500);
		}

		if ($this->item === false)
		{
			throw new \Exception('Rott not found', 404);
		}

		$this->prepareDocument();

		return parent::display($tpl);
	}

	/**
	 * Prepares the document.
	 */
	protected function prepareDocument()
	{
		$app      = Factory::getApplication();
		$menus    = $app->getMenu();
		$title    = null;

		$menu = $menus->getActive();

		if ($menu)
		{
			$this->params->def('page_heading', $this->params->get('page_title', $menu->title));
			$title = $this->params->get('page_title', $menu->title);
		}

		if (empty($title))
		{
			$title = $this->item->title . ' - Harpstedter Bürgerschützen';
		}

		$this->document->setTitle($title);
	}
}
