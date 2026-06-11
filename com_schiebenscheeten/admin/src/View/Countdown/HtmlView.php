<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Countdown;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
    protected $form;

    public function display($tpl = null)
    {
        $this->form = $this->get('Form');
        
        // Add Toolbar
        \Joomla\CMS\Toolbar\ToolbarHelper::title('Countdown Einstellungen', 'clock');
        \Joomla\CMS\Toolbar\ToolbarHelper::apply('countdown.save', 'JTOOLBAR_APPLY');

        parent::display($tpl);
    }
}

