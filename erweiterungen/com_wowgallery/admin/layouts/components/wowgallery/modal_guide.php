<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
?>
<!-- Shortcode Guide Modal -->
<div class="modal fade" id="modal-shortcode-guide" tabindex="-1" aria-labelledby="modal-shortcode-guide-label" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="modal-shortcode-guide-label"><span class="icon-help me-2"></span><?php echo Text::_('COM_WOWGALLERY_GUIDE_HEADER'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php echo \Joomla\CMS\Layout\LayoutHelper::render('components.wowgallery.guide', [], JPATH_ADMINISTRATOR . '/components/com_wowgallery/layouts'); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Schließen</button>
            </div>
        </div>
    </div>
</div>
