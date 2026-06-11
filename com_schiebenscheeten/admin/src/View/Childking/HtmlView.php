<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Childking;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    protected $form;
    protected $item;

    public function display($tpl = null)
    {
        $this->form = $this->get('Form');
        $this->item = $this->get('Item');

        $this->addToolbar();
        parent::display($tpl);
    }

    protected function addToolbar()
    {
        $isNew = ($this->item->id == 0);
        ToolbarHelper::title($isNew ? 'Neuer Kinderkönig' : 'Kinderkönig bearbeiten', 'child');
        ToolbarHelper::save('childking.save');
        ToolbarHelper::cancel('childking.cancel', 'JTOOLBAR_CLOSE');
    }
}