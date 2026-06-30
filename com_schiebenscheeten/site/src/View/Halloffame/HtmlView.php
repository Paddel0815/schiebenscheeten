<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\View\Halloffame;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

\defined('_JEXEC') or die;

/**
 * Halloffame HtmlView
 */
class HtmlView extends BaseHtmlView
{
	public $currentKing;
	public $eras = [];

	/**
	 * Execute and display a template script.
	 */
	public function display($tpl = null)
	{
		$this->currentKing = $this->get('CurrentKing');
		$allKings = $this->get('Kings');

		// Group into eras
		$this->eras = [
			'21' => ['title' => '21. Jahrhundert', 'kings' => []],
			'20' => ['title' => '20. Jahrhundert', 'kings' => []],
			'19' => ['title' => 'Die Gründerzeit', 'kings' => []]
		];

		if ($allKings) {
			foreach ($allKings as $king) {
				$year = (int) $king->king_year;
				if ($year >= 2000) {
					$this->eras['21']['kings'][] = $king;
				} elseif ($year >= 1900) {
					$this->eras['20']['kings'][] = $king;
				} else {
					$this->eras['19']['kings'][] = $king;
				}
			}
		}

		$this->prepareDocument();

		return parent::display($tpl);
	}

	/**
	 * Prepares the document.
	 */
	protected function prepareDocument()
	{
		$this->document->setTitle('Ehrentafel - Harpstedter Bürgerschützen');
		// Add fonts
		$this->document->addStyleSheet('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Source+Sans+3:wght@400;600;700&family=Cinzel+Decorative:wght@700&display=swap');
	}
}
