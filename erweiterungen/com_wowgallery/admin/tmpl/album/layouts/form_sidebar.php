<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

/**
 * @var object $album The album object
 * @var bool $isNew Is this a new album
 */
extract($displayData);
?>
<!-- Status & Ordering -->
<div class="card shadow-sm mb-3">
    <div class="card-header">
        <h5 class="card-title mb-0"><?php echo Text::_('JSTATUS'); ?></h5>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label for="jform_published" class="form-label fw-semibold"><?php echo Text::_('JSTATUS'); ?></label>
            <select name="jform[published]" id="jform_published" class="form-select">
                <option value="1" <?php echo ($album->published == 1) ? 'selected' : ''; ?>><?php echo Text::_('JPUBLISHED'); ?></option>
                <option value="0" <?php echo ($album->published == 0) ? 'selected' : ''; ?>><?php echo Text::_('JUNPUBLISHED'); ?></option>
            </select>
        </div>
        <div class="mb-3">
            <label for="jform_ordering" class="form-label fw-semibold"><?php echo Text::_('JFIELD_ORDERING_LABEL'); ?></label>
            <input type="number" name="jform[ordering]" id="jform_ordering"
                   class="form-control" min="1"
                   value="<?php echo $isNew ? 1 : max(1, (int) $album->ordering); ?>">
        </div>
    </div>
</div>

<!-- Cover Image -->
<div class="card shadow-sm mb-3">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <span class="icon-image me-1"></span><?php echo Text::_('COM_WOWGALLERY_COVER'); ?>
        </h5>
    </div>
    <div class="card-body">
        <?php if (!empty($album->cover_image)) : ?>
            <div class="mb-3 text-center">
                <?php
                $coverSrc = $album->cover_image;
                if (strpos($coverSrc, '/') === false && !empty($album->folder_path)) {
                    $coverSrc = \Joomla\CMS\Uri\Uri::root() . $album->folder_path . '/' . $coverSrc;
                } elseif (!preg_match('/^https?:\/\//', $coverSrc)) {
                    $coverSrc = \Joomla\CMS\Uri\Uri::root() . ltrim($coverSrc, '/');
                }
                ?>
                <img src="<?php echo htmlspecialchars($coverSrc, ENT_QUOTES, 'UTF-8'); ?>"
                     alt="Cover" class="img-fluid rounded" style="max-height:200px;">
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <label for="jform_cover_image" class="form-label"><?php echo Text::_('COM_WOWGALLERY_FIELD_COVER_IMAGE'); ?></label>
            <input type="text" name="jform[cover_image]" id="jform_cover_image"
                   class="form-control"
                   value="<?php echo htmlspecialchars($album->cover_image, ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="images/wowgallery/cover.jpg">
        </div>

        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox"
                   name="jform[cover_auto]" id="jform_cover_auto"
                   value="1"
                   <?php echo ($album->cover_auto) ? 'checked' : ''; ?>>
            <label class="form-check-label" for="jform_cover_auto">
                <?php echo Text::_('COM_WOWGALLERY_FIELD_COVER_AUTO'); ?>
            </label>
        </div>
        <div class="form-text"><?php echo Text::_('COM_WOWGALLERY_COVER_AUTO_DESC'); ?></div>
    </div>
</div>

<!-- Album Info (only when editing) -->
<?php if (!$isNew) : ?>
    <div class="card shadow-sm mb-3">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <span class="icon-info-circle me-1"></span><?php echo Text::_('COM_WOWGALLERY_INFO'); ?>
            </h5>
        </div>
        <div class="card-body">
            <dl class="row mb-0 small">
                <dt class="col-5"><?php echo Text::_('COM_WOWGALLERY_IMAGES'); ?></dt>
                <dd class="col-7"><?php echo (int) ($album->image_count ?? 0); ?></dd>

                <dt class="col-5"><?php echo Text::_('COM_WOWGALLERY_LAST_SYNC'); ?></dt>
                <dd class="col-7">
                    <?php echo !empty($album->last_sync) ? HTMLHelper::_('date', $album->last_sync, 'd.m.Y H:i') : '–'; ?>
                </dd>

                <dt class="col-5">ID</dt>
                <dd class="col-7"><?php echo (int) $album->id; ?></dd>
            </dl>
        </div>
    </div>
<?php endif; ?>
