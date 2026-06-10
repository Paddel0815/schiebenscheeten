<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Album;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
	protected $album;
	protected $images;
	protected $parentOptions;
	protected $pendingJobs = 0;

	public function display($tpl = null)
	{
		$app   = Factory::getApplication();
		$id    = $app->getInput()->getInt('id', 0);
		$model = $app->bootComponent('com_wowgallery')->getMVCFactory()->createModel('Albums', 'Administrator');

		if ($id > 0) {
			$this->album  = $model->getAlbum($id);
			$this->images = $model->getImages($id);
			
			$queueRepo = new SyncQueueRepository(Factory::getContainer()->get(DatabaseInterface::class));
			$this->pendingJobs = $queueRepo->getPendingCountByAlbum($id);
		} else {
			$this->album  = (object) [
				'id'             => 0,
				'parent_id'      => null,
				'title'          => '',
				'alias'          => '',
				'description'    => '',
				'folder_path'    => '',
				'cover_image'    => '',
				'cover_auto'     => 1,
				'param_layout'   => null,
				'param_columns'  => null,
				'param_size'     => null,
				'param_lightbox' => null,
				'param_captions' => null,
				'param_download' => null,
				'param_watermark'=> null,
				'param_keyboard' => null,
				'param_order'    => null,
				'param_limit'    => null,
				'published'      => 1,
				'ordering'       => 0,
				'image_count'    => 0,
				'last_sync'      => null,
			];
			$this->images = [];
		}

		$this->parentOptions = $model->getParentOptions($id);

		// Load and bind the form for dynamic rendering
		$this->form = Form::getInstance('com_wowgallery.album', JPATH_COMPONENT_ADMINISTRATOR . '/forms/album.xml', ['control' => 'jform']);
		if ($this->form) {
			$this->form->bind($this->album);
		}

		$this->addToolbar();
		parent::display($tpl);
	}

	protected function addToolbar()
	{
		$isNew = ($this->album->id == 0);
		ToolbarHelper::title($isNew ? 'WowGallery – Neues Album' : 'WowGallery – Album bearbeiten', 'images');
        if (\Joomla\CMS\Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_wowgallery')) {
            \Joomla\CMS\Toolbar\ToolbarHelper::preferences('com_wowgallery');
        }
	}
}
