<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

HTMLHelper::_('bootstrap.tooltip');
HTMLHelper::_('behavior.multiselect');
HTMLHelper::_('formbehavior.chosen', 'select');
HTMLHelper::_('script', 'com_wowgallery/wowgallery-admin-sort.js', ['version' => 'auto', 'relative' => true]);

$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));
$saveOrder = $listOrder == 'a.ordering';
if ($saveOrder) {
    $saveOrderingUrl = 'index.php?option=com_wowgallery&task=images.saveOrderAjax&tmpl=component';
    HTMLHelper::_('sortablelist.sortable', 'imageList', 'adminForm', strtolower($listDirn), $saveOrderingUrl);
}

// Helper for thumbnail generation

$siteUrl = rtrim(Uri::root(), '/') . '/';

$factory = new \ITServiceHarpstedt\Component\WowGallery\Site\Service\MediaViewModelFactory();
$fakeSettings = new \stdClass();
$fakeSettings->image_format = 'jpg';
$viewModels = $factory->createFromImages($this->items ?? [], $fakeSettings);
$vmMap = [];
foreach ($viewModels as $vm) {
    $vmMap[$vm->getId()] = $vm;
}
?>

<form action="<?php echo Route::_('index.php?option=com_wowgallery&view=images'); ?>" method="post" name="adminForm" id="adminForm">
    
    <?php echo LayoutHelper::render('joomla.searchtools.default', array('view' => $this)); ?>
    
    <?php if (empty($this->items)) : ?>
        <div class="alert alert-info">
            <span class="icon-info-circle" aria-hidden="true"></span><span class="visually-hidden"><?php echo Text::_('INFO'); ?></span>
            <?php echo Text::_('JGLOBAL_NO_MATCHING_RESULTS'); ?>
        </div>
    <?php else : ?>
        <div class="table-responsive">
            <table class="table table-striped" id="imageList">
                <thead>
                    <tr>
                        <th width="1%" class="text-center">
                            <?php echo HTMLHelper::_('searchtools.sort', '', 'a.ordering', $listDirn, $listOrder, null, 'asc', 'JGRID_HEADING_ORDERING', 'icon-menu-2'); ?>
                        </th>
                        <th width="1%" class="text-center">
                            <?php echo HTMLHelper::_('grid.checkall'); ?>
                        </th>
                        <th width="1%" class="text-center">
                            <?php echo HTMLHelper::_('searchtools.sort', 'JSTATUS', 'a.published', $listDirn, $listOrder); ?>
                        </th>
                        <th width="10%">Thumb</th>
                        <th width="30%">
                            <?php echo HTMLHelper::_('searchtools.sort', 'COM_WOWGALLERY_FIELD_TITLE', 'a.title', $listDirn, $listOrder); ?>
                        </th>
                        <th width="30%">
                            <?php echo HTMLHelper::_('searchtools.sort', 'COM_WOWGALLERY_ALBUM', 'a.album_id', $listDirn, $listOrder); ?>
                        </th>
                        <th width="10%">
                            <?php echo HTMLHelper::_('searchtools.sort', 'COM_WOWGALLERY_FIELD_FILESIZE', 'a.filesize', $listDirn, $listOrder); ?>
                        </th>
                        <th width="1%" class="text-nowrap d-none d-md-table-cell">
                            <?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($this->items as $i => $item) : 
                        $canChange = true; 
                        
                        $vm = $vmMap[$item->id] ?? null;
                        $thumbUrl = $vm ? $vm->getPreviewUrl('s', 'jpg') : '';
                        if (!preg_match('#^https?://#i', $thumbUrl)) {
                            $thumbUrl = $siteUrl . ltrim($thumbUrl, '/');
                        }
                    ?>
                        <tr class="row<?php echo $i % 2; ?>" sortable-group-id="<?php echo $item->album_id; ?>" item-id="<?php echo $item->id; ?>">
                            <td class="text-center">
                                <?php
                                $iconClass = '';
                                if (!$saveOrder) {
                                    $iconClass = ' inactive tip-top hasTooltip" title="' . HTMLHelper::tooltipText('JORDERINGDISABLED');
                                }
                                ?>
                                <span class="sortable-handler <?php echo $iconClass; ?>">
                                    <span class="icon-menu" aria-hidden="true"></span>
                                </span>
                                <?php if ($saveOrder) : ?>
                                    <input type="text" style="display:none;" name="order[]" size="5" value="<?php echo $item->ordering; ?>" class="width-20 text-area-order" />
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php echo HTMLHelper::_('grid.id', $i, $item->id); ?>
                            </td>
                            <td class="text-center">
                                <?php echo HTMLHelper::_('jgrid.published', $item->published, $i, 'images.', $canChange, 'cb'); ?>
                            </td>
                            <td>
                                <a href="<?php echo Route::_('index.php?option=com_wowgallery&task=image.edit&id=' . $item->id); ?>">
                                    <img src="<?php echo $thumbUrl; ?>" alt="Thumb" style="max-height: 50px; max-width: 50px; object-fit: cover;" />
                                </a>
                            </td>
                            <td>
                                <div class="name">
                                    <a href="<?php echo Route::_('index.php?option=com_wowgallery&task=image.edit&id=' . $item->id); ?>">
                                        <?php echo $this->escape($item->title ?: $item->filename); ?>
                                    </a>
                                </div>
                                <div class="small">
                                    <?php echo $this->escape($item->filename); ?>
                                </div>
                            </td>
                            <td>
                                <?php echo $this->escape($item->album_title); ?>
                            </td>
                            <td>
                                <?php echo round($item->filesize / 1024, 1); ?> KB
                            </td>
                            <td class="d-none d-md-table-cell">
                                <?php echo $item->id; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php echo $this->pagination->getListFooter(); ?>
    <?php endif; ?>
    
    <input type="hidden" name="task" value="" />
    <input type="hidden" name="boxchecked" value="0" />
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
