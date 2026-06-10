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
use Joomla\CMS\Router\Route;

HTMLHelper::_('script', 'com_wowgallery/wowgallery-admin-sort.js', ['version' => 'auto', 'relative' => true]);
HTMLHelper::_('bootstrap.modal');

?>
<form action="<?php echo Route::_('index.php?option=com_wowgallery&view=albums'); ?>" method="post" name="adminForm" id="adminForm">
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <span class="icon-images me-2"></span><?php echo Text::_('COM_WOWGALLERY_ALBUMS'); ?>
                </h3>
                <div>
                    <a href="#modal-shortcode-guide" data-bs-toggle="modal" class="btn btn-outline-info btn-sm me-2">
                        <span class="icon-book me-1"></span>Shortcode Guide
                    </a>
                    <a href="<?php echo Route::_('index.php?option=com_wowgallery&view=album&layout=edit'); ?>"
                       class="btn btn-success btn-sm">
                        <span class="icon-plus me-1"></span><?php echo Text::_('COM_WOWGALLERY_NEW_ALBUM'); ?>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($this->items)) : ?>
                    <div class="p-5 text-center bg-light m-3 rounded border">
                        <span class="icon-images text-muted d-block mb-3" style="font-size: 4rem;"></span>
                        <h4 class="text-muted mb-3">Noch keine Alben vorhanden</h4>
                        <p class="text-muted mb-4">Starten Sie jetzt und legen Sie Ihre erste Galerie an.</p>
                        <a href="<?php echo Route::_('index.php?option=com_wowgallery&view=album&layout=edit'); ?>" class="btn btn-success btn-lg">
                            <span class="icon-plus me-2"></span>Erstes Album anlegen
                        </a>
                    </div>
                <?php else : ?>
                    <div class="bg-light border-start border-info border-4 p-3 mb-3 d-flex align-items-center">
                        <span class="icon-info-circle fs-4 me-3 text-info"></span>
                        <div>
                            <strong><?php echo Text::_('COM_WOWGALLERY_TIP_HEADER'); ?></strong>
                            <?php echo Text::_('COM_WOWGALLERY_TIP_TEXT'); ?>
                        </div>
                    </div>
                    <div class="table-responsive mt-3">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 1%;" class="text-center"><span class="icon-menu-2"></span></th>
                                    <th style="width: 3%;" class="text-center">#</th>
                                    <th style="width: 5%;" class="text-center"><?php echo Text::_('COM_WOWGALLERY_COVER'); ?></th>
                                    <th><?php echo Text::_('COM_WOWGALLERY_FIELD_TITLE'); ?></th>
                                    <th style="width: 10%;" class="text-center"><?php echo Text::_('COM_WOWGALLERY_IMAGE_COUNT'); ?></th>
                                    <th style="width: 12%;" class="text-center"><?php echo Text::_('COM_WOWGALLERY_LAST_SYNC'); ?></th>
                                    <th style="width: 8%;" class="text-center"><?php echo Text::_('JSTATUS'); ?></th>
                                    <th style="width: 18%;" class="text-center"><?php echo Text::_('COM_WOWGALLERY_ACTIONS'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($this->items as $i => $item) : ?>
                                    <?php
                                    $isChild   = !empty($item->parent_id);
                                    $indent    = $isChild ? 'ps-4' : '';
                                    $editUrl   = Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . (int) $item->id);
                                    $syncUrl   = Route::_('index.php?option=com_wowgallery&task=albums.sync&id=' . (int) $item->id . '&' . \Joomla\CMS\Session\Session::getFormToken() . '=1');
                                    $deleteUrl = Route::_('index.php?option=com_wowgallery&task=albums.delete&id=' . (int) $item->id . '&' . \Joomla\CMS\Session\Session::getFormToken() . '=1');
                                    ?>
                                    <tr class="row<?php echo $i % 2; ?>" sortable-group-id="<?php echo $item->parent_id ?: 0; ?>" item-id="<?php echo $item->id; ?>">
                                        <td class="text-center">
                                            <span class="sortable-handler" style="cursor: move;">
                                                <span class="icon-menu" aria-hidden="true"></span>
                                            </span>
                                            <input type="text" style="display:none;" name="order[]" value="<?php echo $item->ordering; ?>" class="text-area-order" />
                                        </td>
                                        <td class="text-center text-muted"><?php echo (int) $item->id; ?></td>
                                        <td class="text-center">
                                            <?php if (!empty($item->cover_image)) : ?>
                                                <?php
                                                $coverSrc = $item->cover_image;
                                                if (strpos($coverSrc, '/') === false && !empty($item->folder_path)) {
                                                    $coverSrc = \Joomla\CMS\Uri\Uri::root() . $item->folder_path . '/' . $coverSrc;
                                                } elseif (!preg_match('/^https?:\/\//', $coverSrc)) {
                                                    $coverSrc = \Joomla\CMS\Uri\Uri::root() . ltrim($coverSrc, '/');
                                                }
                                                ?>
                                                <img src="<?php echo $this->escape($coverSrc); ?>"
                                                     alt="" style="width:40px; height:40px; object-fit:cover; border-radius:4px;">
                                            <?php else : ?>
                                                <span class="icon-image text-muted" style="font-size:1.5rem;"></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="<?php echo $indent; ?>">
                                            <?php if ($isChild) : ?>
                                                <span class="text-muted me-1">└</span>
                                            <?php endif; ?>
                                            <span class="icon-folder me-1 text-warning"></span>
                                            <a href="<?php echo $editUrl; ?>" class="fw-semibold text-decoration-none">
                                                <?php echo $this->escape($item->title); ?>
                                            </a>
                                            <?php if ($isChild && !empty($item->parent_title)) : ?>
                                                <br><small class="text-muted"><?php echo Text::_('COM_WOWGALLERY_IN'); ?> <?php echo $this->escape($item->parent_title); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary"><?php echo (int) $item->image_count; ?></span>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($item->last_sync)) : ?>
                                                <small><?php echo HTMLHelper::_('date', $item->last_sync, 'd.m.Y H:i'); ?></small>
                                            <?php else : ?>
                                                <small class="text-muted">–</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($item->published) : ?>
                                                <span class="badge bg-success"><?php echo Text::_('JPUBLISHED'); ?></span>
                                            <?php else : ?>
                                                <span class="badge bg-danger"><?php echo Text::_('JUNPUBLISHED'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="<?php echo $editUrl; ?>"
                                                   class="btn btn-outline-primary" title="<?php echo Text::_('JACTION_EDIT'); ?>">
                                                    <span class="icon-pencil-alt"></span>
                                                </a>
                                                <a href="<?php echo $syncUrl; ?>"
                                                   class="btn btn-outline-info" title="<?php echo Text::_('COM_WOWGALLERY_SYNC'); ?>">
                                                    <span class="icon-loop"></span>
                                                </a>
                                                <a href="<?php echo $deleteUrl; ?>"
                                                   class="btn btn-outline-danger"
                                                   title="<?php echo Text::_('JACTION_DELETE'); ?>"
                                                   onclick="return confirm('<?php echo Text::_('COM_WOWGALLERY_CONFIRM_DELETE'); ?>');">
                                                    <span class="icon-trash"></span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php echo HTMLHelper::_('form.token'); ?>
</form>

<?php echo \Joomla\CMS\Layout\LayoutHelper::render('components.wowgallery.modal_guide', [], JPATH_ADMINISTRATOR . '/components/com_wowgallery/layouts'); ?>
