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

$album         = $this->album;
$images        = $this->images;
$parentOptions = $this->parentOptions;
$isNew         = empty($album->id);

// Fix dummy album object for new entries to prevent undefined property warnings
$album->id = $album->id ?? 0;
$album->title = $album->title ?? '';
$album->alias = $album->alias ?? '';
$album->parent_id = $album->parent_id ?? 0;
$album->folder_path = $album->folder_path ?? '';
$album->published = $album->published ?? 1;
$album->ordering = $album->ordering ?? 1;
$album->cover_image = $album->cover_image ?? '';
$album->cover_auto = $album->cover_auto ?? 0;
?>

<form action="<?php echo Route::_('index.php?option=com_wowgallery&task=albums.save'); ?>"
      method="post" name="adminForm" id="adminForm" class="form-validate">

    <!-- Action Buttons -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="<?php echo Route::_('index.php?option=com_wowgallery&view=albums'); ?>"
           class="btn btn-outline-secondary">
            <span class="icon-arrow-left me-1"></span><?php echo Text::_('COM_WOWGALLERY_BACK_TO_LIST'); ?>
        </a>
        <div class="btn-group">
            <button type="submit" class="btn btn-success">
                <span class="icon-save me-1"></span><?php echo Text::_('JAPPLY'); ?>
            </button>
            <?php if (!$isNew) : ?>
                <a href="<?php echo Route::_('index.php?option=com_wowgallery&task=albums.sync&id=' . (int) $album->id . '&' . \Joomla\CMS\Session\Session::getFormToken() . '=1'); ?>"
                   class="btn btn-info">
                    <span class="icon-loop me-1"></span><?php echo Text::_('COM_WOWGALLERY_SYNC'); ?>
                </a>
                <a href="<?php echo Route::_('index.php?option=com_wowgallery&task=albums.forcesync&id=' . (int) $album->id . '&' . \Joomla\CMS\Session\Session::getFormToken() . '=1'); ?>"
                   class="btn btn-warning"
                   onclick="return confirm('<?php echo Text::_('COM_WOWGALLERY_CONFIRM_FORCESYNC'); ?>');">
                    <span class="icon-refresh me-1"></span><?php echo Text::_('COM_WOWGALLERY_BTN_FORCESYNC'); ?>
                </a>
                <a href="<?php echo Route::_('index.php?option=com_wowgallery&task=albums.delete&id=' . (int) $album->id . '&' . \Joomla\CMS\Session\Session::getFormToken() . '=1'); ?>"
                   class="btn btn-danger"
                   onclick="return confirm('<?php echo Text::_('COM_WOWGALLERY_CONFIRM_DELETE'); ?>');">
                    <span class="icon-trash me-1"></span><?php echo Text::_('JACTION_DELETE'); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row">
        <?php if ($this->pendingJobs > 0) : ?>
            <div class="col-12 mb-3">
                <div class="alert alert-warning d-flex align-items-center">
                    <span class="icon-loop me-2 fs-4 wowgallery-spin"></span>
                    <div>
                        <strong><?php echo Text::_('COM_WOWGALLERY_SYNC_PENDING'); ?></strong><br>
                        <?php echo Text::sprintf('COM_WOWGALLERY_SYNC_PENDING_DESC', '<span id="wowgallery-queue-count" class="fw-bold">' . $this->pendingJobs . '</span>'); ?>
                    </div>
                </div>
            </div>
            <style>
            @keyframes wowgallery-spin { 100% { transform: rotate(360deg); } }
            .wowgallery-spin { animation: wowgallery-spin 2s linear infinite; display: inline-block; }
            </style>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const checkQueue = function() {
                    fetch('index.php?option=com_wowgallery&task=albums.queueStatus&id=<?php echo (int) $album->id; ?>&format=json')
                        .then(response => response.json())
                        .then(data => {
                            if (data && data.pending !== undefined) {
                                document.getElementById('wowgallery-queue-count').innerText = data.pending;
                                if (data.pending === 0) {
                                    window.location.reload();
                                } else {
                                    setTimeout(checkQueue, 3000);
                                }
                            }
                        })
                        .catch(err => console.error('Error polling queue status', err));
                };
                setTimeout(checkQueue, 3000);
            });
            </script>
        <?php endif; ?>

        <!-- Left Column: Album Details -->
        <div class="col-lg-8">
            <?php
            echo \Joomla\CMS\Layout\LayoutHelper::render('form_details', [
                'album' => $album,
                'form' => $this->form,
                'parentOptions' => $parentOptions,
                'isNew' => $isNew
            ], JPATH_ADMINISTRATOR . '/components/com_wowgallery/tmpl/album/layouts');
            
            echo \Joomla\CMS\Layout\LayoutHelper::render('form_settings', [
                'album' => $album,
                'form' => $this->form,
                'isNew' => $isNew
            ], JPATH_ADMINISTRATOR . '/components/com_wowgallery/tmpl/album/layouts');
            
            echo \Joomla\CMS\Layout\LayoutHelper::render('image_manager', [
                'album' => $album,
                'images' => $images,
                'isNew' => $isNew
            ], JPATH_ADMINISTRATOR . '/components/com_wowgallery/tmpl/album/layouts');
            ?>
        </div>

        <!-- Right Column: Sidebar -->
        <div class="col-lg-4">
            <?php
            echo \Joomla\CMS\Layout\LayoutHelper::render('form_sidebar', [
                'album' => $album,
                'isNew' => $isNew
            ], JPATH_ADMINISTRATOR . '/components/com_wowgallery/tmpl/album/layouts');
            ?>
        </div>
    </div>

    <input type="hidden" name="task" value="albums.save">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Drag and Drop Logic
    const list = document.getElementById('wowgallery-image-list');
    if (list) {
        let draggedItem = null;

        list.addEventListener('dragstart', function(e) {
            draggedItem = e.target.closest('.wowgallery-sortable-item');
            if (draggedItem) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', ''); // Required for Firefox
                setTimeout(() => {
                    draggedItem.style.opacity = '0.5';
                }, 0);
            }
        });

        list.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            const overItem = e.target.closest('.wowgallery-sortable-item');
            if (overItem && overItem !== draggedItem) {
                const rect = overItem.getBoundingClientRect();
                const next = (e.clientX - rect.left) > (rect.width / 2);
                if (next) {
                    list.insertBefore(draggedItem, overItem.nextSibling);
                } else {
                    list.insertBefore(draggedItem, overItem);
                }
            }
        });

        list.addEventListener('dragend', function(e) {
            if (draggedItem) {
                draggedItem.style.opacity = '1';
                draggedItem = null;
                updateOrdering();
            }
        });

        function updateOrdering() {
            const items = list.querySelectorAll('.wowgallery-sortable-item');
            items.forEach((item, index) => {
                const input = item.querySelector('input[name*="[ordering]"]');
                if (input) {
                    input.value = index + 1;
                }
            });
        }

        // Listen for manual manual input changes
        const orderInputs = list.querySelectorAll('input[name*="[ordering]"]');
        orderInputs.forEach(input => {
            // Prevent Enter from submitting the whole album form
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.blur(); // Trigger the change event
                }
            });

            input.addEventListener('change', function() {
                let newPos = parseInt(this.value, 10);
                if (isNaN(newPos) || newPos < 1) newPos = 1;
                
                const itemToMove = this.closest('.wowgallery-sortable-item');
                const items = Array.from(list.querySelectorAll('.wowgallery-sortable-item'));
                const maxPos = items.length;
                if (newPos > maxPos) newPos = maxPos;
                
                // Remove itemToMove from array
                const currentIndex = items.indexOf(itemToMove);
                if (currentIndex > -1) {
                    items.splice(currentIndex, 1);
                    // Insert itemToMove at newPos - 1
                    items.splice(newPos - 1, 0, itemToMove);
                    
                    // Re-append to DOM in new order
                    items.forEach(item => list.appendChild(item));
                    
                    // Normalize the values to 1, 2, 3...
                    updateOrdering();
                }
            });
        });
    }

    // Select All Checkbox
    const selectAll = document.getElementById('wowgallery-select-all');
    if (selectAll) {
        selectAll.addEventListener('change', function(e) {
            const cbs = document.querySelectorAll('.wowgallery-cb');
            cbs.forEach(cb => cb.checked = e.target.checked);
        });
    }
});
</script>
<style>
.wowgallery-sortable-item {
    cursor: grab;
}
.wowgallery-sortable-item:active {
    cursor: grabbing;
}
.wowgallery-sortable-item .input-group-text .icon-menu {
    cursor: grab;
}
</style>
