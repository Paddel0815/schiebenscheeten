<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;

/**
 * @var object $album The album object
 * @var array $images Array of image objects
 * @var bool $isNew Is this a new album
 */
extract($displayData);
?>
<style>
.wowgallery-admin-thumb {
    transition: transform 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.2s ease, padding 0.2s ease, background-color 0.2s ease;
    cursor: zoom-in;
    position: relative;
    z-index: 1;
}
.wowgallery-admin-thumb:hover {
    transform: scale(2.5);
    z-index: 9999;
    box-shadow: 0 15px 35px rgba(0,0,0,0.4);
    border-radius: 4px;
    background-color: transparent !important;
    padding: 0 !important;
}
</style>

<!-- Synced Images (only when editing existing album) -->
<?php if (!$isNew && !empty($images)) : ?>
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <h5 class="card-title mb-2 mb-md-0">
                <span class="icon-images me-1"></span><?php echo Text::_('COM_WOWGALLERY_IMAGES'); ?>
                <span class="badge bg-secondary ms-2"><?php echo count($images); ?></span>
            </h5>
            <div class="d-flex align-items-center gap-2">
                <div class="form-check m-0 me-2">
                    <input class="form-check-input" type="checkbox" id="wowgallery-select-all" title="<?php echo Text::_('COM_WOWGALLERY_SELECT_ALL'); ?>">
                    <label class="form-check-label small" for="wowgallery-select-all"><?php echo Text::_('COM_WOWGALLERY_SELECT_ALL_SHORT'); ?></label>
                </div>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-success" onclick="Joomla.submitbutton('albums.publishImages')" title="<?php echo Text::_('COM_WOWGALLERY_PUBLISH_SELECTED'); ?>">
                        <span class="icon-publish"></span>
                    </button>
                    <button type="button" class="btn btn-outline-warning" onclick="Joomla.submitbutton('albums.unpublishImages')" title="<?php echo Text::_('COM_WOWGALLERY_UNPUBLISH_SELECTED'); ?>">
                        <span class="icon-unpublish"></span>
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="if(confirm('<?php echo Text::_('COM_WOWGALLERY_CONFIRM_DELETE_SELECTED'); ?>')) Joomla.submitbutton('albums.deleteImages')" title="<?php echo Text::_('COM_WOWGALLERY_DELETE_SELECTED'); ?>">
                        <span class="icon-trash"></span>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3" id="wowgallery-image-list">
                <?php foreach ($images as $img) : ?>
                    <div class="col-6 col-md-4 col-lg-3 wowgallery-sortable-item" draggable="true">
                        <div class="card h-100 border position-relative">
                            <div class="position-absolute top-0 start-0 m-1" style="z-index: 10;">
                                <input type="checkbox" name="cid[]" value="<?php echo (int) $img->id; ?>" class="form-check-input wowgallery-cb border-secondary">
                            </div>
                            <?php
                            $params    = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
                            $format    = $params->get('param_image_format', 'jpg');
                            $baseName  = pathinfo($img->filename, PATHINFO_FILENAME);
                            $thumbPath = \Joomla\CMS\Uri\Uri::root() . \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::getCacheUrl((int) $album->id, $img->filename, 's', $format);
                            $mThumbPath = \Joomla\CMS\Uri\Uri::root() . \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::getCacheUrl((int) $album->id, $img->filename, 'm', $format);
                            $absThumb  = \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::getCachePath((int) $album->id, $img->filename, 's', $format);
                            $cacheBust = is_file($absThumb) ? filemtime($absThumb) : time();
                            $fallback  = "data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100%25' height='100%25'%3E%3Crect width='100%25' height='100%25' fill='%23f8f9fa'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-size='14px' fill='%236c757d'%3EFehlt%3C/text%3E%3C/svg%3E";
                            ?>
                            <div style="height:120px; background-color:#f8f9fa; padding:5px; text-align:center; display:flex; align-items:center; justify-content:center; overflow:visible;">
                                <img src="<?php echo htmlspecialchars($thumbPath, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo $cacheBust; ?>"
                                     data-hover="<?php echo htmlspecialchars($mThumbPath, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo $cacheBust; ?>"
                                     onmouseenter="this.dataset.orig = this.src; this.src = this.dataset.hover;"
                                     onmouseleave="this.src = this.dataset.orig;"
                                     alt="<?php echo htmlspecialchars($img->title ?: $img->filename, ENT_QUOTES, 'UTF-8'); ?>"
                                     class="wowgallery-admin-thumb"
                                     style="max-height:100%; max-width:100%; object-fit:contain;"
                                     onerror="this.onerror=null; this.src='<?php echo htmlspecialchars($fallback, ENT_QUOTES, 'UTF-8'); ?>';">
                            </div>
                            <div class="card-body p-2">
                                <input type="text"
                                       name="images[<?php echo (int) $img->id; ?>][title]"
                                       class="form-control form-control-sm mb-1"
                                       value="<?php echo htmlspecialchars($img->title, ENT_QUOTES, 'UTF-8'); ?>"
                                       placeholder="<?php echo Text::_('COM_WOWGALLERY_FIELD_TITLE'); ?>">
                                
                                <div class="input-group input-group-sm mb-1">
                                    <span class="input-group-text" title="<?php echo Text::_('JFIELD_ORDERING_LABEL'); ?>"><span class="icon-menu"></span></span>
                                    <input type="number"
                                           name="images[<?php echo (int) $img->id; ?>][ordering]"
                                           class="form-control"
                                           value="<?php echo max(1, (int) $img->ordering); ?>"
                                           min="1"
                                           placeholder="<?php echo Text::_('JFIELD_ORDERING_LABEL'); ?>">
                                </div>

                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox"
                                           name="images[<?php echo (int) $img->id; ?>][published]"
                                           value="1"
                                           <?php echo $img->published ? 'checked' : ''; ?>>
                                    <label class="form-check-label small">
                                        <?php echo Text::_('JPUBLISHED'); ?>
                                    </label>
                                </div>
                            </div>
                            <div class="card-footer p-1 text-center">
                                <small class="text-muted"><?php echo htmlspecialchars($img->filename, ENT_QUOTES, 'UTF-8'); ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php elseif (!$isNew) : ?>
    <div class="alert alert-info">
        <span class="icon-info-circle me-1"></span><?php echo Text::_('COM_WOWGALLERY_NO_IMAGES_SYNCED'); ?>
    </div>
<?php endif; ?>
