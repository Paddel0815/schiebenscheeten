<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Ehrentafel;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    protected ;
    protected ;

    public function display( = null)
    {
        ->form = ->get('Form');
        ->item = ->get('Item');

        ->addToolbar();
        parent::display();
    }

    protected function addToolbar()
    {
        ToolbarHelper::title('Schützenkönig Medien bearbeiten', 'camera');
        ToolbarHelper::save('ehrentafel.save');
        ToolbarHelper::cancel('ehrentafel.cancel', 'JTOOLBAR_CLOSE');
    }
}