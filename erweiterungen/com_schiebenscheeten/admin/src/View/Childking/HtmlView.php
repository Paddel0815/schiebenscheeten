<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Childking;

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
         = (->item->id == 0);
        ToolbarHelper::title( ? 'Neuer Kinderkönig' : 'Kinderkönig bearbeiten', 'child');
        ToolbarHelper::save('childking.save');
        ToolbarHelper::cancel('childking.cancel', 'JTOOLBAR_CLOSE');
    }
}