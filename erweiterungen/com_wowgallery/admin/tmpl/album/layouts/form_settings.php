<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;

/**
 * @var Joomla\CMS\Form\Form $form The form object
 */
extract($displayData);
?>
<div class="card shadow-sm mb-3">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <span class="icon-cog me-1"></span><?php echo Text::_('COM_WOWGALLERY_CASCADING_SETTINGS'); ?>
        </h5>
    </div>
    <div class="card-body">
        <p class="text-muted small mb-3"><?php echo Text::_('COM_WOWGALLERY_CASCADING_HINT'); ?></p>

        <div class="row">
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_layout'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_columns'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_row_height'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_columns_tablet'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_columns_mobile'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_size'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_order'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_image_format'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_quality_jpg'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_quality_webp'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_quality_avif'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_lightbox'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_lightbox_effect'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_lightbox_duration'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_hover_effect'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_captions'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_pagination'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_limit'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_step'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3"><hr><h6 class="fw-bold"><?php echo Text::_('COM_WOWGALLERY_HEADING_ADVANCED'); ?></h6></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('password'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('smart_filter'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_keyboard'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_download'); ?></div>
            <div class="col-md-4 mb-3"><?php echo $form->renderField('param_social_share'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3"><hr><h6 class="fw-bold"><?php echo Text::_('COM_WOWGALLERY_HEADING_COLORS'); ?></h6></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_color_bg'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_color_text_below'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_color_bg_overlay'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('param_color_text_overlay'); ?></div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3"><hr><h6 class="fw-bold"><?php echo Text::_('COM_WOWGALLERY_HEADING_WATERMARK'); ?></h6></div>
            <div class="col-md-12 mb-3"><?php echo $form->renderField('param_watermark'); ?></div>
            <div class="col-md-12 mb-3"><?php echo $form->renderField('watermark_image'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('watermark_text'); ?></div>
            <div class="col-md-6 mb-3"><?php echo $form->renderField('watermark_opacity'); ?></div>
        </div>
    </div>
</div>
