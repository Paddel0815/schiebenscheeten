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

use Joomla\CMS\Component\ComponentHelper;
use Joomla\Registry\Registry;

/**
 * Resolves cascading settings from Global → Album → Shortcode/Module levels.
 *
 * Each parameter can be overridden at a lower level. NULL or empty values in a
 * lower level fall through to the next higher level, ensuring sensible defaults
 * are always present.
 *
 * @since 1.0.0
 */
class SettingsResolver
{
    /**
     * Supported setting keys with their default values.
     *
     * @var array<string, mixed>
     * @since 1.0.0
     */
    private const DEFAULTS = [
        'layout'      => 'grid',
        'columns'     => 3,
        'columns_tablet' => 2,
        'columns_mobile' => 1,
        'size'        => 'm',
        'lightbox'    => 1,
        'captions'    => 'hover',
        'download'    => 0,
        'watermark'   => 0,
        'watermark_image' => '',
        'watermark_text'  => '',
        'watermark_opacity' => 0,
        'keyboard'    => 1,
        'order'       => 'ordering',
        'color_bg'         => '',
        'color_text_below' => '',
        'color_bg_overlay' => '',
        'color_text_overlay' => '',
        'limit'       => 0,
        'step'        => 12,
        'row_height'  => 3,
        'image_format'=> 'jpg',
        'lightbox_effect' => 'zoom',
        'lightbox_duration' => 333,
        'hover_effect' => 'zoom',
        'pagination'  => 'none',
        'social_share'=> 0,
        'quality_jpg' => 82,
        'quality_webp'=> 82,
        'quality_avif'=> 60,
    ];

    /**
     * Get the list of all available parameter keys.
     *
     * @return array
     */
    public static function getParamKeys(): array
    {
        return array_keys(self::DEFAULTS);
    }

    /**
     * Resolve settings by cascading Global → Album → Shortcode parameters.
     *
     * @param   object|null  $album           Album object (must have a 'params' property that is
     *                                        a JSON string or Registry object), or null.
     * @param   array        $shortcodeParams Key-value pairs from shortcode or module override.
     *
     * @return  object  Resolved settings object with all supported keys populated.
     *
     * @since   1.0.0
     */
    public static function resolve(?object $album, array $shortcodeParams = []): object
    {
        // Layer 1: Hard-coded defaults
        $resolved = self::DEFAULTS;

        // Layer 2: Global component configuration
        $globalParams = ComponentHelper::getParams('com_wowgallery');

        if ($globalParams instanceof Registry) {
            $resolved = self::mergeLayer($resolved, $globalParams->toArray());
        }

        // Layer 3: Album-level parameters
        if ($album !== null) {
            $albumParams = self::extractAlbumParams($album);
            $resolved    = self::mergeLayer($resolved, $albumParams);
        }

        // Layer 4: Shortcode / Module overrides
        if (!empty($shortcodeParams)) {
            $resolved = self::mergeLayer($resolved, $shortcodeParams);
        }

        // Cast numeric values to their proper types
        $resolved = self::castTypes($resolved);

        return (object) $resolved;
    }

    /**
     * Merge a layer of parameters onto the current resolved values.
     *
     * Only keys that exist in the DEFAULTS are considered. NULL and empty string
     * values in the new layer are ignored (fall through to the existing value).
     *
     * @param   array  $current  Current resolved values.
     * @param   array  $layer    New layer of parameters to merge.
     *
     * @return  array  Merged values.
     *
     * @since   1.0.0
     */
    private static function mergeLayer(array $current, array $layer): array
    {
        foreach (self::DEFAULTS as $key => $default) {
            $value = null;

            if (array_key_exists($key, $layer)) {
                $value = $layer[$key];
            } elseif (array_key_exists('param_' . $key, $layer)) {
                $value = $layer['param_' . $key];
            } else {
                continue;
            }

            // Skip null and empty string – fall through to higher level
            if ($value === null || $value === '') {
                continue;
            }

            $current[$key] = $value;
        }

        return $current;
    }

    /**
     * Extract album parameters from the album object.
     *
     * The album may store parameters as a JSON string, a Registry object,
     * or an associative array.
     *
     * @param   object  $album  Album object.
     *
     * @return  array  Album parameters as an associative array.
     *
     * @since   1.0.0
     */
    private static function extractAlbumParams(object $album): array
    {
        // First check if the album has direct properties matching our setting keys
        $directParams = [];

        foreach (array_keys(self::DEFAULTS) as $key) {
            $paramKey = 'param_' . $key;
            if (isset($album->$paramKey)) {
                $directParams[$key] = $album->$paramKey;
            } elseif (isset($album->$key)) {
                $directParams[$key] = $album->$key;
            }
        }

        // Then check the params property
        $params = $album->params ?? null;

        if ($params instanceof Registry) {
            $paramsArray = $params->toArray();
        } else {
            $registry = new Registry($params);
            $paramsArray = $registry->toArray();
        }

        // Direct album properties take precedence over params JSON
        return array_merge($paramsArray, $directParams);
    }

    /**
     * Cast resolved values to their appropriate PHP types.
     *
     * @param   array  $values  Resolved values.
     *
     * @return  array  Type-cast values.
     *
     * @since   1.0.0
     */
    private static function castTypes(array $values): array
    {
        $intKeys = ['columns', 'columns_tablet', 'columns_mobile', 'lightbox', 'download', 'watermark', 'keyboard', 'limit', 'social_share', 'lightbox_duration', 'step', 'row_height', 'quality_jpg', 'quality_webp', 'quality_avif'];

        foreach ($intKeys as $key) {
            if (isset($values[$key])) {
                $values[$key] = (int) $values[$key];
            }
        }

        if (isset($values['columns']) && $values['columns'] < 1) {
            $values['columns'] = 1;
        }

        // Validate layout value
        $validLayouts = ['grid', 'justified', 'masonry', 'slider'];

        if (!in_array($values['layout'], $validLayouts, true)) {
            $values['layout'] = 'grid';
        }

        // Validate size value
        $validSizes = ['s', 'm', 'l', 'xl'];

        if (!in_array($values['size'], $validSizes, true)) {
            $values['size'] = 'm';
        }

        // Validate lightbox_effect
        $validEffects = ['zoom', 'fade', 'slide', 'blossom', 'flip', 'bounce', 'none'];
        if (isset($values['lightbox_effect']) && !in_array($values['lightbox_effect'], $validEffects, true)) {
            $values['lightbox_effect'] = 'zoom';
        }

        // Validate captions value
        $validCaptions = ['hover', 'below', 'none'];

        if (!in_array($values['captions'], $validCaptions, true)) {
            $values['captions'] = 'hover';
        }

        // Validate order value
        $validOrders = ['ordering', 'title', 'filename', 'date_taken', 'created', 'random'];

        if (!in_array($values['order'], $validOrders, true)) {
            $values['order'] = 'ordering';
        }

        // Validate image format
        $validFormats = ['jpg', 'webp', 'avif'];

        if (!isset($values['image_format']) || !in_array($values['image_format'], $validFormats, true)) {
            $values['image_format'] = 'jpg';
        }

        return $values;
    }
}
