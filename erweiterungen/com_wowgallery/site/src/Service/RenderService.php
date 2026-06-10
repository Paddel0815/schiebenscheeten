<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

 * Handles CSS/JS asset registration, template selection, and Schema.org JSON-LD
 * generation. Returns a complete HTML string ready for display.
 *
 * @since 1.0.0
 */
use ITServiceHarpstedt\Component\WowGallery\Site\ViewModel\MediaViewModel;
class RenderService
{
    /**
     * Valid layout names mapped to their template files.
     *
     * @var array<string, string>
     * @since 1.0.0
     */
    private const LAYOUTS = [
        'grid'      => 'grid',
        'justified' => 'justified',
        'masonry'   => 'masonry',
        'slider'    => 'slider',
    ];

    /**
     * Maximum number of images to include in JSON-LD markup to prevent payload bloat.
     */
    private const JSON_LD_MAX_IMAGES = 50;

    /**
     * Render a gallery with the given images and settings.
     *
     * @param   MediaViewModel[] $images    Array of MediaViewModel objects.
     * @param   object       $settings  Resolved settings from SettingsResolver.
     * @param   object|null  $album     Album object (optional, used for metadata).
     *
     * @return  string  Complete HTML output for the gallery.
     *
     * @since   1.0.0
     */
    public static function render(array $images, object $settings, ?object $album = null, bool $onlyItems = false): string
    {
        if (empty($images)) {
            if ($onlyItems) return '';
            return '<div class="wowgallery wowgallery-empty">'
                . '<p>' . htmlspecialchars(\Joomla\CMS\Language\Text::_('COM_WOWGALLERY_NO_IMAGES'), ENT_QUOTES, 'UTF-8') . '</p>'
                . '</div>';
        }

        // Register CSS and JS assets
        if (!$onlyItems) {
            self::registerAssets($settings);
        }

        // Select layout
        $layout = self::LAYOUTS[$settings->layout] ?? 'grid';

        // Generate unique gallery ID
        $galleryId = 'wowgallery-' . ($album->id ?? uniqid('g', true));

        // Random + Pagination ist architektur-bedingt inkonsistent
        if (($settings->order ?? '') === 'random' && ($settings->pagination ?? 'none') !== 'none') {
            $settings->pagination = 'none';
        }

        // If pagination is "none", use a hard limit to prevent OOM
        if (($settings->pagination ?? 'none') === 'none') {
            $settings->limit = 500; // Hard limit instead of 0
        }

        // Build inline styles from custom colors
        $styles = [];
        if (!empty($settings->color_bg)) {
            $styles[] = '--wowgallery-skeleton-base: ' . $settings->color_bg . ';';
        }
        if (!empty($settings->color_text_below)) {
            $styles[] = '--wowgallery-caption-below-color: ' . $settings->color_text_below . ';';
        }
        if (!empty($settings->color_bg_overlay)) {
            $styles[] = '--wowgallery-caption-bg: ' . $settings->color_bg_overlay . ';';
        }
        if (!empty($settings->color_text_overlay)) {
            $styles[] = '--wowgallery-caption-color: ' . $settings->color_text_overlay . ';';
        }

        // Append layout-specific CSS variables
        if ($layout === 'grid' || $layout === 'masonry') {
            $cols = max(1, (int) ($settings->columns ?? 3));
            $colsTablet = max(1, (int) ($settings->columns_tablet ?? 2));
            $colsMobile = max(1, (int) ($settings->columns_mobile ?? 1));
            
            $styles[] = '--wowgallery-columns: ' . $cols . ';';
            $styles[] = '--wowgallery-cols-tablet: ' . $colsTablet . ';';
            $styles[] = '--wowgallery-cols-mobile: ' . $colsMobile . ';';
        } elseif ($layout === 'justified') {
            $rowHeightMap   = [1 => 120, 2 => 180, 3 => 240, 4 => 320, 5 => 420];
            $rowHeightScale = (int) ($settings->row_height ?? 3);
            $rowHeight      = $rowHeightMap[$rowHeightScale] ?? 280;
            $styles[] = '--wowgallery-row-height: ' . $rowHeight . 'px;';
        }

        $inlineStyleAttr = empty($styles) ? '' : ' style="' . htmlspecialchars(implode(' ', $styles), ENT_QUOTES, 'UTF-8') . '"';

        $lastId = 0;
        if (!empty($images)) {
            $lastImg = end($images);
            $lastId = $lastImg->getId();
        }

        $supportsAvif = function_exists('imageavif') || (extension_loaded('imagick') && in_array('AVIF', \Imagick::queryFormats()));

        // Build template data
        $templateData = [
            'images'      => $images,
            'settings'    => $settings,
            'album'       => $album,
            'galleryId'   => $galleryId,
            'baseUrl'     => Uri::root(true),
            'inlineStyle' => $inlineStyleAttr,
            'onlyItems'   => $onlyItems,
            'cursor'      => $lastId,
            'supportsAvif'=> $supportsAvif,
        ];

        // Render the layout template
        $html = self::renderTemplate($layout, $templateData);

        // Append Schema.org JSON-LD
        if (!$onlyItems) {
            $html .= self::generateJsonLd($images, $album, $settings->image_format);
        }

        return $html;
    }

    /**
     * Register required CSS and JavaScript assets.
     *
     * @param   object  $settings  Resolved gallery settings.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private static function registerAssets(object $settings): void
    {
        try {
            $app = Factory::getApplication();
            $doc = $app->getDocument();

            if ($doc === null || $doc->getType() !== 'html') {
                return;
            }

            $wa = $doc->getWebAssetManager();

            // Register and use core gallery styles
            if (!$wa->assetExists('style', 'com_wowgallery.gallery')) {
                $wa->registerStyle(
                    'com_wowgallery.gallery',
                    'com_wowgallery/wowgallery.css',
                    ['version' => 'auto']
                );
            }

            $wa->useStyle('com_wowgallery.gallery');

            // Register and use core gallery script
            if (!$wa->assetExists('script', 'com_wowgallery.gallery')) {
                $wa->registerScript(
                    'com_wowgallery.gallery',
                    'com_wowgallery/wowgallery.js',
                    ['version' => 'auto'],
                    ['defer' => true]
                );
            }

            $wa->useScript('com_wowgallery.gallery');

            // If lightbox is enabled, register PhotoSwipe assets
            if (!empty($settings->lightbox)) {
                if (!$wa->assetExists('style', 'com_wowgallery.photoswipe')) {
                    $wa->registerStyle(
                        'com_wowgallery.photoswipe',
                        'com_wowgallery/photoswipe/photoswipe.css',
                        ['version' => 'auto']
                    );
                }

                $wa->useStyle('com_wowgallery.photoswipe');

                if (!$wa->assetExists('script', 'com_wowgallery.photoswipe')) {
                    $wa->registerScript(
                        'com_wowgallery.photoswipe',
                        'com_wowgallery/photoswipe/photoswipe-lightbox.esm.min.js',
                        ['version' => 'auto'],
                        ['type' => 'module']
                    );
                }

                $wa->useScript('com_wowgallery.photoswipe');
            }
        } catch (\Throwable $e) {
            \Joomla\CMS\Log\Log::add('WowGallery asset registration failed: ' . $e->getMessage(), \Joomla\CMS\Log\Log::WARNING, 'com_wowgallery');
        }
    }

    /**
     * Render a layout template file and return its output.
     *
     * @param   string  $layout  Layout name (grid, justified, masonry, slider).
     * @param   array   $data    Template data to extract into the template scope.
     *
     * @return  string  Rendered HTML.
     *
     * @since   1.0.0
     */
    private static function renderTemplate(string $layout, array $data): string
    {
        // Look for the template file
        $templatePath = JPATH_ROOT . '/components/com_wowgallery/tmpl/layouts/' . $layout . '.php';

        // Fallback: check the administrator side
        if (!is_file($templatePath)) {
            $templatePath = JPATH_ROOT . '/administrator/components/com_wowgallery/tmpl/layouts/' . $layout . '.php';
        }

        if (!is_file($templatePath)) {
            return '<div class="wowgallery wowgallery-error">'
                . '<p>Layout template not found: ' . htmlspecialchars($layout, ENT_QUOTES, 'UTF-8') . '</p>'
                . '</div>';
        }

        // Make $data available to the template (Joomla standard for JLayouts is $displayData, but we use $data)
        // Use a Closure to prevent variable leaking while allowing extract()
        return (static function(array $data, string $templatePath): string {
            extract($data, EXTR_SKIP);
            ob_start();
            try {
                include $templatePath;
            } catch (\Throwable $e) {
                ob_end_clean();
                return '<div class="wowgallery wowgallery-error">'
                    . '<p>Error rendering gallery layout.</p>'
                    . '</div>';
            }
            return ob_get_clean();
        })($data, $templatePath);
    }

    /**
     * Generate Schema.org JSON-LD markup for the image gallery.
     *
     * @param   array        $images  Array of image objects.
     * @param   object|null  $album   Album object.
     * @param   string       $format  Image format ('jpg' or 'webp').
     *
     * @return  string  HTML script tag with JSON-LD or empty string.
     *
     * @since   1.0.0
     */
    private static function generateJsonLd(array $images, ?object $album = null, string $format = 'jpg'): string
    {
        $baseUrl = rtrim(Uri::root(), '/') . '/';

        $items = array_slice($images, 0, self::JSON_LD_MAX_IMAGES);

        $imageObjects = array_map(function (MediaViewModel $img) use ($album, $format, $baseUrl): array {
            $url = $img->getPreviewUrl('l', $format);
            
            $obj = [
                '@type'       => 'ImageObject',
                'contentUrl'  => $url,
                'name'        => htmlspecialchars($img->getTitle(), ENT_QUOTES, 'UTF-8'),
            ];
            if ($img->getWidth() > 0 && $img->getHeight() > 0) {
                $obj['width']  = $img->getWidth();
                $obj['height'] = $img->getHeight();
            }
            // dateCreated omitted for now or extracted from DTO if added later
            return $obj;
        }, $items);

        $schema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'ImageGallery',
            'name'            => htmlspecialchars($album->title ?? \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_GALLERY_DEFAULT_TITLE'), ENT_QUOTES, 'UTF-8'),
            'description'     => htmlspecialchars(strip_tags($album->description ?? ''), ENT_QUOTES, 'UTF-8'),
            'url'             => Uri::current(),
            'image'           => $imageObjects,
            'numberOfItems'   => count($imageObjects),
            'copyrightHolder' => [
                '@type' => 'Organization',
                'name'  => Factory::getApplication()->get('sitename', 'Website'),
            ],
        ];

        try {
            $json = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR);
            return "\n" . '<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>' . "\n";
        } catch (\JsonException $e) {
            return '';
        }
    }



    /**
     * Build the HTML5 sizes attribute string based on layout.
     *
     * @param   string  $layout   Layout type (grid, masonry, justified, slider).
     * @param   int     $columns  Number of columns for desktop.
     *
     * @return  string  Sizes string.
     *
     * @since   1.0.2
     */
    public static function buildSizes(string $layout, int $columns): string
    {
        // Mobile First: always assume 100vw on small screens (up to 768px).
        // Then, progressively adjust based on the layout and columns.
        
        if ($layout === 'slider') {
            // Slider items typically take 30% width on desktop
            return '(max-width: 768px) 100vw, calc(30vw - 12px)';
        }

        if ($layout === 'justified') {
            // Justified layout height is fixed, width varies. Roughly 33vw on desktop.
            return '(max-width: 768px) 100vw, calc(33.33vw - 12px)';
        }

        // Grid & Masonry: divide viewport width by number of columns.
        // We use calc() to approximate the width on large screens accounting for gap
        $desktopVw = round(100 / max(1, $columns), 2);
        return '(max-width: 768px) 100vw, calc(' . $desktopVw . 'vw - 12px)';
    }

    /**
     * Render the unified HTML structure for a media item (picture or video).
     *
     * @param MediaViewModel $img          Image view model
     * @param object|null  $album        Album object
     * @param object       $settings     Settings object
     * @param bool         $supportsAvif Whether AVIF is supported
     * @param string       $sizesAttr    Pre-calculated sizes attribute
     * @param string       $baseUrl      Base URL for relative paths
     *
     * @return string
     */
    public static function renderMediaHtml(MediaViewModel $img, ?object $album, object $settings, bool $supportsAvif, string $sizesAttr, string $baseUrl): string
    {
        $altText = htmlspecialchars($img->getTitle(), ENT_QUOTES, 'UTF-8');
        $isVideo = $img->isVideo();

        $html = '';

        if ($isVideo) {
            $html .= '<video class="wg-media wg-video-player" src="' . htmlspecialchars($img->getOriginalUrl(), ENT_QUOTES, 'UTF-8') . '" loop muted playsinline preload="metadata"></video>';
            $html .= '<div class="wg-play-overlay"><svg viewBox="0 0 24 24" width="48" height="48"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></div>';
        } else {
            $html .= '<picture>';
            
            if ($supportsAvif) {
                $srcsetAvif = $img->getSrcset('xl', 'avif');
                if ($srcsetAvif) {
                    $html .= '<source type="image/avif" srcset="' . htmlspecialchars($srcsetAvif, ENT_QUOTES, 'UTF-8') . '" sizes="' . htmlspecialchars($sizesAttr, ENT_QUOTES, 'UTF-8') . '">';
                }
            }

            $srcsetWebp = $img->getSrcset('xl', 'webp');
            if ($srcsetWebp) {
                $html .= '<source type="image/webp" srcset="' . htmlspecialchars($srcsetWebp, ENT_QUOTES, 'UTF-8') . '" sizes="' . htmlspecialchars($sizesAttr, ENT_QUOTES, 'UTF-8') . '">';
            }

            $thumbUrl = $img->getPreviewUrl('xl', $settings->image_format ?? 'jpg');
            
            $html .= '<img class="wg-media" src="' . htmlspecialchars($thumbUrl, ENT_QUOTES, 'UTF-8') . '" alt="' . $altText . '" loading="lazy" decoding="async" />';
            $html .= '</picture>';
        }

        return $html;
    }
}
