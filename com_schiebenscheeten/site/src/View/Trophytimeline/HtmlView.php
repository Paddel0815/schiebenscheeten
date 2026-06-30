<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\View\Trophytimeline;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;

\defined('_JEXEC') or die;

/**
 * Trophytimeline HtmlView
 */
class HtmlView extends BaseHtmlView
{
	/**
	 * Display the view
	 */
	public function display($tpl = null)
	{
		$this->items       = $this->get('Items');
		$this->competition = $this->get('Competition');

		if (!$this->competition) {
			Factory::getApplication()->enqueueMessage('Pokal nicht gefunden.', 'error');
			return false;
		}

		$this->prepareDocument();

		parent::display($tpl);
	}

	/**
	 * Prepares the document.
	 */
	protected function prepareDocument()
	{
		$this->document->setTitle($this->competition->title . ' Historie - Harpstedter Bürgerschützen');
		$this->document->addStyleSheet('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Source+Sans+3:wght@400;600;700&display=swap');
		$this->document->addStyleSheet('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
	}
}
