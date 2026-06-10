<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

/**
 * Justified layout template for WowGallery.
 *
 * Images fill rows edge-to-edge with equal row heights.
 * Relies on JavaScript (wowgallery.js) for final row height calculation.
 *
 * @var   array   $images     Array of image objects.
 * @var   object  $settings   Resolved gallery settings.
 * @var   object  $album      Album object (may be null).
 * @var   string  $galleryId  Unique gallery DOM ID.
 * @var   string  $baseUrl    Site base URL (relative).
 */

defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Site\Service\RenderService;

$images      = $data['images'] ?? [];
$settings    = $data['settings'] ?? null;
$album       = $data['album'] ?? null;
$galleryId   = $data['galleryId'] ?? '';
$baseUrl     = $data['baseUrl'] ?? '';
$inlineStyle = $data['inlineStyle'] ?? '';

$captionMode = $settings->captions ?? 'hover';
$lightbox    = !empty($settings->lightbox);
$download    = !empty($settings->download);
$size        = $settings->size ?? 'm';
$limit       = (int) ($settings->limit ?? 0);
$step        = (int) ($settings->step ?? 12);
$pagination  = $settings->pagination ?? 'none';
$totalImages = count($images);

$rowHeightScale = (int) ($settings->row_height ?? 3);
$onlyItems   = $data['onlyItems'] ?? false;

if (!$onlyItems):
?>
<div id="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
     class="wowgallery wowgallery-justified"<?php echo $inlineStyle; ?>
     data-wowgallery-layout="justified"
     data-wowgallery-lightbox="<?php echo $lightbox ? '1' : '0'; ?>"
     data-wowgallery-effect="<?php echo htmlspecialchars($settings->lightbox_effect ?? 'zoom', ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-duration="<?php echo (int)($settings->lightbox_duration ?? 333); ?>"
     data-wowgallery-captions="<?php echo htmlspecialchars($captionMode, ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-download="<?php echo $download ? '1' : '0'; ?>"
     data-wowgallery-share="<?php echo !empty($settings->social_share) ? '1' : '0'; ?>"
     data-wowgallery-keyboard="<?php echo !empty($settings->keyboard) ? '1' : '0'; ?>"
     data-wowgallery-limit="<?php echo $limit; ?>"
     data-wowgallery-pagination="<?php echo htmlspecialchars($settings->pagination ?? 'none', ENT_QUOTES, 'UTF-8'); ?>"
     data-wowgallery-row-height="<?php echo (int)($settings->row_height ?? 280); ?>"
     data-wowgallery-album-id="<?php echo (int)($album->id ?? 0); ?>"
     data-wowgallery-cursor="<?php echo (int)($data['cursor'] ?? 0); ?>"
     role="region"
     aria-label="<?php echo htmlspecialchars($album->title ?? \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_GALLERY_DEFAULT_TITLE'), ENT_QUOTES, 'UTF-8'); ?>">

    <div class="wg-filter-bar-container"></div>
    <div class="wowgallery-items wowgallery-justified-items">
<?php endif; ?>
        <?php foreach ($images as $index => $image) :
            if ($limit > 0 && $index >= $limit) break;
            $format      = $settings->image_format ?? 'jpg';
            $thumbUrl    = $image->getPreviewUrl($size, $format);
            $fullUrl     = $image->getPreviewUrl('xl', $format);
            $originalUrl = $image->getOriginalUrl();
            $title       = $image->getTitle();
            $desc        = $image->getDescription();
            $srcset      = $image->getSrcset('xl', $format);
            $sizesAttr   = RenderService::buildSizes('justified', 3);
            $width       = $image->getWidth() ?? 0;
            $height      = $image->getHeight() ?? 0;
            $dimsAttr    = ($width > 0 && $height > 0) ? ' width="' . $width . '" height="' . $height . '"' : '';
            
            $ratio  = ($height > 0) ? round($width / $height, 4) : 1.5;
            $hidden = ($pagination !== 'none' && $step > 0 && $index >= $step) ? ' style="display:none;" data-wowgallery-hidden="1"' : '';
            $isVideo      = str_starts_with($image->mime_type ?? '', 'video/');
            $supportsAvif = $data['supportsAvif'] ?? false;
            
            // F-029: Screenreader Fallback
            $altText = $title ?: ($desc ?: 'Bild ' . ($index + 1) . ' von ' . $totalImages);
            
            $itemClass = '';
            $effect = $settings->hover_effect ?? 'zoom';
            if ($effect === 'lift') $itemClass = ' wowgallery-overflow-visible';
            elseif ($effect === 'tilt') $itemClass = ' wowgallery-hover-tilt-item';
        ?>
        <figure class="wowgallery-item wowgallery-item-justified<?php echo $itemClass; ?><?php if ($isVideo) echo ' wowgallery-video wg-video'; ?>"
                style="--wowgallery-ratio: <?php echo round($ratio, 4); ?>;<?php if ($pagination !== 'none' && $step > 0 && $index >= $step) echo ' display:none;'; ?>"
                data-wowgallery-index="<?php echo $index; ?>"
                data-wowgallery-ratio="<?php echo round($ratio, 4); ?>"
                data-tags="<?php echo htmlspecialchars($image->getTagsString(), ENT_QUOTES, 'UTF-8'); ?>"
                <?php if ($pagination !== 'none' && $step > 0 && $index >= $step) echo ' data-wowgallery-hidden="1"'; ?>>
            <a href="<?php echo htmlspecialchars($baseUrl . '/' . $fullUrl, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if ($lightbox && $width > 0 && $height > 0) : ?>
               data-pswp-width="<?php echo $width; ?>"
               data-pswp-height="<?php echo $height; ?>"
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php elseif ($lightbox) : ?>
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php endif; ?>
               data-wowgallery-download="<?php echo htmlspecialchars($baseUrl . '/' . $originalUrl, ENT_QUOTES, 'UTF-8'); ?>"
               class="wowgallery-link"
               aria-label="<?php echo htmlspecialchars($altText, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="wowgallery-thumb-wrapper wowgallery-hover-<?php echo htmlspecialchars($settings->hover_effect ?? 'zoom', ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo RenderService::renderMediaHtml($image, $album, $settings, $supportsAvif, $sizesAttr, $baseUrl . '/'); ?>
                </div>

                <?php if ($captionMode === 'hover' && ($title || $desc)) : ?>
                <div class="wowgallery-caption wowgallery-caption-overlay">
                    <?php if ($title) : ?>
                    <span class="wowgallery-caption-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                    <?php if ($desc) : ?>
                    <span class="wowgallery-caption-desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </a>

            <?php if ($captionMode === 'below' && ($title || $desc)) : ?>
            <figcaption class="wowgallery-caption wowgallery-caption-below">
                <?php if ($title) : ?>
                <span class="wowgallery-caption-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
                <?php if ($desc) : ?>
                <span class="wowgallery-caption-desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </figcaption>
            <?php endif; ?>
        </figure>
        <?php endforeach; ?>
<?php if (!$onlyItems): ?>
    </div>

    <?php
        $renderedCount = ($limit > 0) ? min(count($images), $limit) : count($images);
        if ($pagination !== 'none' && $step > 0 && $renderedCount >= $step) :
    ?>
    <div class="wowgallery-loadmore">
        <button type="button"
                class="wowgallery-loadmore-btn"
                data-wowgallery-loadmore="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
                data-wowgallery-step="<?php echo $step; ?>">
            Mehr laden
        </button>
    </div>
    <?php endif; ?>

</div>
<?php endif; ?>
