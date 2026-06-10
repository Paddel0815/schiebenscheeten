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
use Joomla\CMS\Uri\Uri;

HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('behavior.keepalive');

$siteUrl = rtrim(Uri::root(), '/') . '/';

$factory = new \ITServiceHarpstedt\Component\WowGallery\Site\Service\MediaViewModelFactory();
$fakeSettings = new \stdClass();
$fakeSettings->image_format = 'jpg';
$vm = $factory->createFromImage($this->item, $fakeSettings);

$thumbUrl = $vm->getPreviewUrl('m', 'jpg');
if (!preg_match('#^https?://#i', $thumbUrl)) {
    $thumbUrl = $siteUrl . ltrim($thumbUrl, '/');
}

// If it's a video, show the video player or poster
$isVideo = $vm->isVideo();
$posterUrl = '';
if ($isVideo) {
    $posterUrl = $vm->getPreviewUrl('xl', 'jpg');
    if (!preg_match('#^https?://#i', $posterUrl)) {
        $posterUrl = $siteUrl . ltrim($posterUrl, '/');
    }
}
?>

<form action="<?php echo Route::_('index.php?option=com_wowgallery&layout=edit&id=' . (int) $this->item->id); ?>" method="post" name="adminForm" id="item-form" class="form-validate">

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <?php echo $this->form->renderField('filename'); ?>
                    <?php echo $this->form->renderField('title'); ?>
                    <?php echo $this->form->renderField('description'); ?>
                </div>
            </div>
            
            <?php if ($isVideo): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <strong><?php echo Text::_('COM_WOWGALLERY_VIDEO_THUMBNAIL_SETTINGS'); ?></strong>
                </div>
                <div class="card-body">
                    <p class="text-muted"><?php echo Text::_('COM_WOWGALLERY_VIDEO_THUMBNAIL_INFO'); ?></p>
                    <?php echo $this->form->renderField('thumbnail_path'); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">
                    <strong><?php echo Text::_('COM_WOWGALLERY_IMAGE_PREVIEW'); ?></strong>
                </div>
                <div class="card-body text-center bg-light">
                    <?php if ($isVideo): ?>
                        <div class="ratio ratio-16x9">
                            <video src="<?php echo $siteUrl . ltrim($this->item->filename, '/'); ?>" controls poster="<?php echo $posterUrl; ?>"></video>
                        </div>
                    <?php else: ?>
                        <img src="<?php echo $thumbUrl; ?>" alt="Preview" class="img-fluid img-thumbnail" style="max-height: 300px;" />
                    <?php endif; ?>
                    <div class="mt-2 text-muted small">
                        <?php echo $this->item->width; ?>x<?php echo $this->item->height; ?> px
                        | <?php echo round($this->item->filesize / 1024, 1); ?> KB
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php echo $this->form->renderField('published'); ?>
                    <?php echo $this->form->renderField('tags'); ?>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="task" value="" />
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
