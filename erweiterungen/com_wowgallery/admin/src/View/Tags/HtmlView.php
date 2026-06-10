<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Tags;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;

class HtmlView extends BaseHtmlView
{
    protected $items;
    protected $pagination;
    protected $state;
    public $filterForm;
    public $activeFilters;

    public function display($tpl = null)
    {
        $this->items         = $this->get('Items');
        $this->pagination    = $this->get('Pagination');
        $this->state         = $this->get('State');
        $this->filterForm    = $this->get('FilterForm');
        $this->activeFilters = $this->get('ActiveFilters');

        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        $this->addToolbar();
        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        ToolbarHelper::title(Text::_('COM_WOWGALLERY_TAGS'), 'tags');
        ToolbarHelper::addNew('tag.add');
        ToolbarHelper::editList('tag.edit');
        ToolbarHelper::publish('tags.publish', 'JTOOLBAR_PUBLISH', true);
        ToolbarHelper::unpublish('tags.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        ToolbarHelper::deleteList('', 'tags.delete');
        if (\Joomla\CMS\Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_wowgallery')) {
            \Joomla\CMS\Toolbar\ToolbarHelper::preferences('com_wowgallery');
        }
    }
}
