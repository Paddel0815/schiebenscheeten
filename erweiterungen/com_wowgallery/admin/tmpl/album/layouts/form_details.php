<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;

/**
 * @var object $album The album object
 * @var Joomla\CMS\Form\Form $form The form object
 * @var array $parentOptions Array of parent album options
 * @var bool $isNew Is this a new album
 */
extract($displayData);
?>
<div class="card shadow-sm mb-3">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <span class="icon-folder me-1"></span><?php echo Text::_('COM_WOWGALLERY_ALBUM_DETAILS'); ?>
        </h5>
    </div>
    <div class="card-body">
        <input type="hidden" name="jform[id]" value="<?php echo (int) $album->id; ?>">

        <div class="mb-3">
            <label for="jform_title" class="form-label fw-semibold">
                <?php echo Text::_('COM_WOWGALLERY_FIELD_TITLE'); ?> <span class="text-danger">*</span>
            </label>
            <input type="text" name="jform[title]" id="jform_title"
                   class="form-control" required
                   value="<?php echo htmlspecialchars($album->title, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="mb-3">
            <?php echo $form->renderField('sub_title'); ?>
        </div>

        <div class="mb-3">
            <label for="jform_alias" class="form-label fw-semibold">
                <?php echo Text::_('COM_WOWGALLERY_FIELD_ALIAS'); ?>
            </label>
            <input type="text" name="jform[alias]" id="jform_alias"
                   class="form-control"
                   value="<?php echo htmlspecialchars($album->alias, ENT_QUOTES, 'UTF-8'); ?>"
                   <?php echo !$isNew ? 'readonly' : ''; ?>
                   placeholder="<?php echo Text::_('COM_WOWGALLERY_ALIAS_AUTO'); ?>">
        </div>

        <div class="mb-3">
            <label for="jform_parent_id" class="form-label fw-semibold">
                <?php echo Text::_('COM_WOWGALLERY_FIELD_PARENT'); ?>
            </label>
            <select name="jform[parent_id]" id="jform_parent_id" class="form-select">
                <option value=""><?php echo Text::_('COM_WOWGALLERY_NO_PARENT'); ?></option>
                <?php foreach ($parentOptions as $parent) : ?>
                    <option value="<?php echo (int) $parent->id; ?>"
                        <?php echo ($album->parent_id == $parent->id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($parent->title, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="jform_folder_path" class="form-label fw-semibold">
                <?php echo Text::_('COM_WOWGALLERY_FIELD_FOLDER_PATH'); ?>
            </label>
            <select name="jform[folder_path]" id="jform_folder_path" class="form-select">
                <option value=""><?php echo Text::_('COM_WOWGALLERY_NO_FOLDER_SYNC'); ?></option>
                <?php
                $baseDir = JPATH_ROOT . '/images';
                if (is_dir($baseDir)) {
                    $folders = \Joomla\CMS\Filesystem\Folder::folders($baseDir, '.', true, true);
                    if ($folders) {
                        sort($folders);
                        foreach ($folders as $f) {
                            $relPath = str_replace(JPATH_ROOT . '/', '', str_replace('\\', '/', $f));
                            $selected = ($album->folder_path === $relPath) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($relPath, ENT_QUOTES, 'UTF-8') . '" ' . $selected . '>' . htmlspecialchars($relPath, ENT_QUOTES, 'UTF-8') . '</option>';
                        }
                    }
                }
                ?>
            </select>
            <div class="form-text"><?php echo Text::_('COM_WOWGALLERY_FIELD_FOLDER_PATH_DESC'); ?></div>
        </div>

        <div class="mb-3">
            <?php echo $form->renderField('description'); ?>
        </div>
    </div>
</div>
