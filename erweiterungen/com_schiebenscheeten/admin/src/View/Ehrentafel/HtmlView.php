<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Ehrentafel;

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
        ToolbarHelper::title('Schützenkönig Medien bearbeiten', 'camera');
        ToolbarHelper::save('ehrentafel.save');
        ToolbarHelper::cancel('ehrentafel.cancel', 'JTOOLBAR_CLOSE');
    }
}