<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\View\Afterpartyregistrations;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Uri\Uri;

class HtmlView extends BaseHtmlView
{
	public array $data = [];

	public function display($tpl = null): void
	{
		$this->data = $this->getModel()->getData();
		$document = Factory::getApplication()->getDocument();
		$document->getWebAssetManager()->useStyle('com_schiebenscheeten.admin');
		$document->addStyleSheet(Uri::root(true) . '/media/com_schiebenscheeten/css/admin.css?v=0.3.1');
		parent::display($tpl);
	}
}
