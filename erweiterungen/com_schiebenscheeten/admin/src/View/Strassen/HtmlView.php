<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Strassen;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
    protected $rotts;
    protected $strassen;

    public function display($tpl = null)
    {
        $model = $this->getModel();
        $this->rotts = $model->getRotts();
        $this->strassen = $model->getStrassen();

        // Add Toolbar
        \Joomla\CMS\Toolbar\ToolbarHelper::title('Straßen & Karte', 'map');

        parent::display($tpl);
    }
}
