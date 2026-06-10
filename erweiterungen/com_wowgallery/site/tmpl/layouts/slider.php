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
 * Slider layout template for WowGallery.
 *
 * Horizontal scroll container with CSS scroll-snap, touch-swipe support,
 * navigation arrows, and dot indicators.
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
$totalImages = count($images);

?>
$onlyItems   = $data['onlyItems'] ?? false;
$autoplay    = !empty($settings->autoplay);

if (!$onlyItems):
?>
<div id="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
     class="wowgallery wowgallery-slider"<?php echo $inlineStyle; ?>
     data-wowgallery-layout="slider"
     data-wowgallery-total="<?php echo $totalImages; ?>"
     data-wowgallery-album-id="<?php echo (int)($album->id ?? 0); ?>"
     data-wowgallery-cursor="<?php echo (int)($data['cursor'] ?? 0); ?>"
     role="region"
     aria-label="<?php echo htmlspecialchars($album->title ?? \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_GALLERY_DEFAULT_TITLE'), ENT_QUOTES, 'UTF-8'); ?>"
     aria-roledescription="Karussell">

    <!-- Navigation arrow: previous -->
    <button type="button"
            class="wowgallery-slider-nav wowgallery-slider-prev"
            data-wowgallery-slider-prev="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
            aria-label="Vorheriges Bild"
            aria-controls="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>-track">
        <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
    </button>

    <!-- Scroll track -->
    <div class="wowgallery-slider-track"
         id="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>-track"
         role="group"
         aria-label="Bildergalerie-Slides"
         tabindex="0">
<?php endif; ?>

        <?php foreach ($images as $index => $image) :
            $format      = $settings->image_format ?? 'jpg';
            $thumbUrl    = $image->getPreviewUrl($size, $format);
            $fullUrl     = $image->getPreviewUrl('xl', $format);
            $originalUrl = $image->getOriginalUrl();
            $title       = $image->getTitle();
            $desc        = $image->getDescription();
            $srcset      = $image->getSrcset('xl', $format);
            $sizesAttr   = RenderService::buildSizes('slider', 1);
            $width       = $image->getWidth() ?? 0;
            $height      = $image->getHeight() ?? 0;
            $hidden      = ($pagination !== 'none' && $step > 0 && $index >= $step) ? ' style="display:none;" data-wowgallery-hidden="1"' : '';
            $isVideo     = $image->isVideo();
            $supportsAvif = $data['supportsAvif'] ?? false;
            
            // F-029: Screenreader Fallback
            $altText = $title ?: ($desc ?: 'Bild ' . ($index + 1) . ' von ' . $totalImages);
            
            $itemClass = '';
            $effect = $settings->hover_effect ?? 'zoom';
            if ($effect === 'lift') $itemClass = ' wowgallery-overflow-visible';
            elseif ($effect === 'tilt') $itemClass = ' wowgallery-hover-tilt-item';
        ?>
        <figure class="swiper-slide wowgallery-item wowgallery-item-slider<?php echo $itemClass; ?><?php if ($isVideo) echo ' wowgallery-video wg-video'; ?>"
             data-wowgallery-index="<?php echo $index; ?>"
             data-tags="<?php echo htmlspecialchars($image->getTagsString(), ENT_QUOTES, 'UTF-8'); ?>"
             role="group"
             aria-roledescription="Slide"
             aria-label="Bild <?php echo ($index + 1); ?> von <?php echo $totalImages; ?>"<?php echo $hidden; ?>>
            <a href="<?php echo htmlspecialchars($baseUrl . '/' . $fullUrl, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if ($lightbox && $width > 0 && $height > 0) : ?>
               data-pswp-width="<?php echo $width; ?>"
               data-pswp-height="<?php echo $height; ?>"
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php elseif ($lightbox) : ?>
               data-pswp-srcset="<?php echo htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8'); ?>"
               <?php endif; ?>
               data-wowgallery-download="<?php echo htmlspecialchars($baseUrl . '/' . $originalUrl, ENT_QUOTES, 'UTF-8'); ?>"
               class="wowgallery-link wowgallery-link-slider"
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

    <!-- Navigation arrow: next -->
    <button type="button"
            class="wowgallery-slider-nav wowgallery-slider-next"
            data-wowgallery-slider-next="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
            aria-label="Nächstes Bild"
            aria-controls="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>-track">
        <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
    </button>

    <!-- Dot indicators -->
    <?php if ($totalImages > 1) : ?>
    <div class="wowgallery-slider-dots" role="tablist" aria-label="Slide-Navigation">
        <?php for ($i = 0; $i < $totalImages; $i++) : ?>
        <button type="button"
                class="wowgallery-slider-dot<?php echo $i === 0 ? ' is-active' : ''; ?>"
                data-wowgallery-slider-dot="<?php echo $i; ?>"
                data-wowgallery-gallery="<?php echo htmlspecialchars($galleryId, ENT_QUOTES, 'UTF-8'); ?>"
                role="tab"
                aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                aria-label="Slide <?php echo ($i + 1); ?>">
            <span class="wowgallery-sr-only">Slide <?php echo ($i + 1); ?></span>
        </button>
        <?php endfor; ?>
    </div>
    <?php endif; ?>

</div>
<?php endif; ?>
