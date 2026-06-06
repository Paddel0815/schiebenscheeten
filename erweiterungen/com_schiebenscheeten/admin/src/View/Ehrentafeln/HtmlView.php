<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Ehrentafeln;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    public $adultKings;
    public $childKings;

    public function display($tpl = null)
    {
        $model = $this->getModel();
        $this->adultKings = $model->getAdultKings();
        $this->childKings = $model->getChildKings();

        $this->addToolbar();
        parent::display($tpl);
    }

    protected function addToolbar()
    {
        ToolbarHelper::title('Ehrentafeln (Könige & Kinderkönige)', 'star');
    }
}
