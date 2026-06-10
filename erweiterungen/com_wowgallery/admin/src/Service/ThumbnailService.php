<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

/**
 * Service to generate WebP thumbnails in multiple sizes.
 *
 * Creates small (200px), medium (400px), and large (800px) width thumbnails
 * using the GD library. Handles auto-rotation based on EXIF orientation and
 * caches results in media/com_wowgallery/cache/{album_id}/.
 *
 * @since 1.0.0
 */
class ThumbnailService
{
    private ?\Joomla\Database\DatabaseInterface $db;
    private WatermarkService $watermarkService;

    public function __construct(?\Joomla\Database\DatabaseInterface $db = null, ?WatermarkService $watermarkService = null)
    {
        $this->db = $db;
        $this->watermarkService = $watermarkService ?: new WatermarkService();
    }
    /**
     * Thumbnail size definitions: prefix => max width in pixels.
     *
     * @var array<string, int>
     * @since 1.0.0
     */
    private const SIZES = [
        's' => 200,
        'm' => 400,
        'l' => 800,
        'xl' => 1280,
    ];

    /**
     * Generate thumbnails for a source image in all three sizes.
     *
     * @param   string    $sourcePath   Absolute path to the source image.
     * @param   int       $albumId      Album ID (used for cache directory).
     * @param   string    $filename     Base filename (without path).
     * @param   int|null  $orientation  EXIF orientation value (1–8) or null.
     * @param   string    $format       Format: 'jpg' or 'webp'.
     *
     * @return  bool  True if all thumbnails were generated successfully.
     *
     * @since   1.0.0
     */
    public function generate(string $sourcePath, int $albumId, string $filename, ?int $orientation = null, string $format = 'jpg', ?object $settings = null): bool
    {
        // F-031: Safely increase memory limit for large images
        @ini_set('memory_limit', '512M');
        
        try {
            if (!is_file($sourcePath) || !is_readable($sourcePath)) {
                return false;
            }

            if (!extension_loaded('gd') && !extension_loaded('imagick')) {
                return false;
            }

            if ($orientation === null && function_exists('exif_read_data')) {
                $exif = @exif_read_data($sourcePath);
                if (isset($exif['Orientation'])) {
                    $orientation = (int) $exif['Orientation'];
                }
            }

            $hash = md5($filename);
            $shard = substr($hash, 0, 2) . '/' . substr($hash, 2, 2);
            
            $cacheDir = JPATH_ROOT . '/media/com_wowgallery/cache/' . $albumId . '/' . $shard;
            if (!is_dir($cacheDir)) {
                \Joomla\CMS\Filesystem\Folder::create($cacheDir);
            }
            $sourceMtime = filemtime($sourcePath);
            $allSuccess = true;

            $baseName = pathinfo($filename, PATHINFO_FILENAME);
            $cacheBaseName = $baseName;

            if ($settings === null) {
                $db = $this->db ?? \Joomla\CMS\Factory::getContainer()->get(\Joomla\Database\DatabaseInterface::class);
                $query = $db->getQuery(true)
                    ->select('*')
                    ->from($db->quoteName('#__wowgallery_albums'))
                    ->where($db->quoteName('id') . ' = :id')
                    ->bind(':id', $albumId);
                $db->setQuery($query);
                $album = $db->loadObject();
                $settings = \ITServiceHarpstedt\Component\WowGallery\Site\Service\SettingsResolver::resolve($album);
            }
            
            $watermarkConfig = null;
            if (!empty($settings->watermark)) {
                $watermarkConfig = [
                    'watermark_image'   => $settings->watermark_image ?? null,
                    'watermark_text'    => $settings->watermark_text ?? null,
                    'watermark_opacity' => $settings->watermark_opacity ?? null,
                ];
            }

            $jpgQuality = (int) ($settings->quality_jpg ?? 82);
            $webpQuality = (int) ($settings->quality_webp ?? 82);
            $avifQuality = (int) ($settings->quality_avif ?? 50);

            $params = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
            $allowedSizesRaw = $params->get('derivative_sizes', ['s', 'm', 'l', 'xl']);
            $allowedSizes = is_array($allowedSizesRaw) ? $allowedSizesRaw : explode(',', (string)$allowedSizesRaw);

            foreach (self::SIZES as $prefix => $maxWidth) {
                if (!in_array($prefix, $allowedSizes)) {
                    continue;
                }
                
                $outputPath = $cacheDir . '/' . $prefix . '_' . $cacheBaseName . '.' . $format;

                if (is_file($outputPath) && filemtime($outputPath) >= $sourceMtime) {
                    continue;
                }

                $wmCfg = null;
                if ($watermarkConfig !== null && in_array($prefix, ['l', 'xl'])) {
                    $wmCfg = $watermarkConfig;
                }

                if (!$this->generateSingle($sourcePath, $outputPath, $maxWidth, $orientation, $format, $wmCfg, $jpgQuality, $webpQuality, $avifQuality)) {
                    $allSuccess = false;
                }
            }

            return $allSuccess;
        } finally {
            // Restore original memory limit
            @ini_restore('memory_limit');
        }
    }

    /**
     * Generate a single thumbnail at the given maximum width.
     *
     * @param   string    $sourcePath   Absolute path to the source image.
     * @param   string    $outputPath   Absolute path for the output file.
     * @param   int       $maxWidth     Maximum width in pixels.
     * @param   int|null  $orientation  EXIF orientation value (1–8) or null.
     * @param   string    $format       Format: 'jpg' or 'webp'.
     * @param   array|null $watermarkConfig Configuration array for watermark, or null.
     * @param   int       $jpgQuality   JPEG Quality 10-100.
     * @param   int       $webpQuality  WebP Quality 10-100.
     *
     * @param   int       $avifQuality  AVIF Quality 10-100.
     *
     * @return  bool  True on success.
     *
     * @since   1.0.0
     */
    private function generateSingle(string $sourcePath, string $outputPath, int $maxWidth, ?int $orientation = null, string $format = 'jpg', ?array $watermarkConfig = null, int $jpgQuality = 82, int $webpQuality = 82, int $avifQuality = 50): bool
    {
        if (extension_loaded('imagick')) {
            $success = $this->generateSingleImagick($sourcePath, $outputPath, $maxWidth, $format, $watermarkConfig, $jpgQuality, $webpQuality, $avifQuality);
            if ($success) {
                return true;
            }
            // If Imagick fails for any reason, fallback to GD
        }

        return $this->generateSingleGD($sourcePath, $outputPath, $maxWidth, $orientation, $format, $watermarkConfig, $jpgQuality, $webpQuality, $avifQuality);
    }

    /**
     * Generate a single thumbnail using Imagick.
     */
    private function generateSingleImagick(string $sourcePath, string $outputPath, int $maxWidth, string $format = 'jpg', ?array $watermarkConfig = null, int $jpgQuality = 82, int $webpQuality = 82, int $avifQuality = 50): bool
    {
        try {
            $imagick = new \Imagick($sourcePath);

            // Auto-orient based on EXIF
            if (method_exists($imagick, 'autoOrient')) {
                $imagick->autoOrient();
            }

            // Strip profiles and comments to reduce file size (except color profiles if needed, but for thumbnails stripping is best)
            $imagick->stripImage();

            $srcWidth = $imagick->getImageWidth();
            $srcHeight = $imagick->getImageHeight();

            // Only downscale
            if (max($srcWidth, $srcHeight) > $maxWidth) {
                // width, height, bestfit, fill
                $imagick->thumbnailImage($maxWidth, $maxWidth, true);
            }

            // Ensure output directory exists
            $dir = dirname($outputPath);
            if (!is_dir($dir)) {
                if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
                    $imagick->clear();
                    $imagick->destroy();
                    return false;
                }
            }

            if ($watermarkConfig !== null) {
                $opacity = max(10, min(100, (int) ($watermarkConfig['watermark_opacity'] ?? 50)));
                $watermarkImage = $watermarkConfig['watermark_image'] ?? null;
                $watermarkText  = $watermarkConfig['watermark_text'] ?? '';
                
                $applied = false;
                
                if ($watermarkImage !== null && $watermarkImage !== '') {
                    $realPath = \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\FileHelper::getSafePath($watermarkImage);
                    
                    if ($realPath) {
                        $wm = new \Imagick($realPath);
                        $wmWidth = $wm->getImageWidth();
                        $wmHeight = $wm->getImageHeight();
                        
                        $srcWidth = $imagick->getImageWidth();
                        $srcHeight = $imagick->getImageHeight();
                        
                        $maxWmWidth = (int) ($srcWidth * 0.25);
                        if ($wmWidth > $maxWmWidth) {
                            $scale = $maxWmWidth / $wmWidth;
                            $wm->thumbnailImage($maxWmWidth, (int)($wmHeight * $scale), true);
                            $wmWidth = $wm->getImageWidth();
                            $wmHeight = $wm->getImageHeight();
                        }
                        
                        if ($opacity < 100) {
                            if (method_exists($wm, 'setImageOpacity')) {
                                $wm->setImageOpacity($opacity / 100);
                            } else {
                                $wm->evaluateImage(\Imagick::EVALUATE_MULTIPLY, $opacity / 100, \Imagick::CHANNEL_ALPHA);
                            }
                        }
                        
                        $destX = $srcWidth - $wmWidth - 20; // 20 is the MARGIN
                        $destY = $srcHeight - $wmHeight - 20;
                        
                        $imagick->compositeImage($wm, \Imagick::COMPOSITE_OVER, $destX, $destY);
                        $wm->clear();
                        $wm->destroy();
                        $applied = true;
                    }
                }
                
                // If there's only a text watermark, fallback to GD to reuse font rendering logic
                if (!$applied && $watermarkText !== '') {
                    $imagick->clear();
                    $imagick->destroy();
                    return false; // Force fallback to GD
                }
            }

            $imagick->setImageFormat($format);
            if ($format === 'webp') {
                $imagick->setImageCompressionQuality($webpQuality);
                $imagick->setOption('webp:lossless', 'false');
                $imagick->setOption('webp:method', '6'); // Max compression effort
            } elseif ($format === 'avif') {
                $imagick->setImageCompressionQuality($avifQuality);
            } else {
                $imagick->setImageCompressionQuality($jpgQuality);
                $imagick->setImageCompression(\Imagick::COMPRESSION_JPEG);
            }

            $result = $imagick->writeImage($outputPath);
            
            $imagick->clear();
            $imagick->destroy();
            
            return $result;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Generate a single thumbnail using GD (Fallback).
     */
    private function generateSingleGD(string $sourcePath, string $outputPath, int $maxWidth, ?int $orientation = null, string $format = 'jpg', ?array $watermarkConfig = null, int $jpgQuality = 82, int $webpQuality = 82, int $avifQuality = 50): bool
    {
        try {
            $source = $this->loadImage($sourcePath);

            if ($source === null) {
                return false;
            }

            // Auto-rotate based on EXIF orientation
            if ($orientation !== null && $orientation > 1) {
                $source = $this->autoRotate($source, $orientation);
            }

            $srcWidth  = imagesx($source);
            $srcHeight = imagesy($source);

            $longestSide = max($srcWidth, $srcHeight);

            // Only downscale, never upscale
            if ($longestSide <= $maxWidth) {
                $scaled = $source;
            } else {
                if ($srcWidth >= $srcHeight) {
                    $newWidth  = $maxWidth;
                    $newHeight = (int) round($srcHeight * ($maxWidth / $srcWidth));
                } else {
                    $newHeight = $maxWidth;
                    $newWidth  = (int) round($srcWidth * ($maxWidth / $srcHeight));
                }
                
                $scaled = imagescale($source, $newWidth, $newHeight, IMG_BICUBIC);

                if ($scaled === false) {
                    imagedestroy($source);

                    return false;
                }

                // Free the original if we created a new resource
                if ($scaled !== $source) {
                    imagedestroy($source);
                }
            }

            // Apply Watermark if requested
            if ($watermarkConfig !== null) {
                $this->watermarkService->applyToImageResource($scaled, $watermarkConfig);
            }

            // Ensure output directory exists
            $dir = dirname($outputPath);

            if (!is_dir($dir)) {
                if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
                    imagedestroy($scaled);

                    return false;
                }
            }

            // Save as chosen format
            if ($format === 'avif' && function_exists('imageavif')) {
                $result = imageavif($scaled, $outputPath, $avifQuality);
            } elseif ($format === 'avif' && function_exists('imagewebp')) {
                // Fallback to WebP if AVIF is requested but not supported by GD
                $fallbackPath = preg_replace('/\.avif$/i', '.webp', $outputPath);
                $result = imagewebp($scaled, $fallbackPath, $webpQuality);
                $format = 'webp'; // Update format variable so DB matches the actually written file
            } elseif ($format === 'webp' && function_exists('imagewebp')) {
                $result = imagewebp($scaled, $outputPath, $webpQuality);
            } else {
                // Final fallback to JPEG
                $fallbackPath = preg_replace('/\.(avif|webp)$/i', '.jpg', $outputPath);
                $result = imagejpeg($scaled, $fallbackPath, $jpgQuality);
            }
            imagedestroy($scaled);

            return $result;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Load an image from file into a GD resource.
     *
     * @param   string  $path  Absolute file path.
     *
     * @return  \GdImage|null  GD image resource or null on failure.
     *
     * @since   1.0.0
     */
    private function loadImage(string $path): ?\GdImage
    {
        $info = @getimagesize($path);

        if ($info === false) {
            return null;
        }

        $mime = $info['mime'] ?? '';

        $image = match ($mime) {
            'image/jpeg'          => @imagecreatefromjpeg($path),
            'image/png'           => @imagecreatefrompng($path),
            'image/gif'           => @imagecreatefromgif($path),
            'image/webp'          => @imagecreatefromwebp($path),
            default               => null,
        };

        if ($image === false) {
            return null;
        }

        // Preserve transparency for PNG/WebP/GIF
        if (in_array($mime, ['image/png', 'image/webp', 'image/gif'], true) && $image !== null) {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
        }

        return $image;
    }

    /**
     * Apply auto-rotation based on EXIF orientation tag.
     *
     * @param   \GdImage  $image       GD image resource.
     * @param   int       $orientation EXIF orientation value (1–8).
     *
     * @return  \GdImage  Rotated/flipped image resource.
     *
     * @since   1.0.0
     */
    private function autoRotate(\GdImage $image, int $orientation): \GdImage
    {
        $rotated = match ($orientation) {
            2 => $this->flipImage($image, IMG_FLIP_HORIZONTAL),
            3 => imagerotate($image, 180, 0),
            4 => $this->flipImage($image, IMG_FLIP_VERTICAL),
            5 => $this->flipImage(imagerotate($image, 270, 0), IMG_FLIP_HORIZONTAL),
            6 => imagerotate($image, 270, 0),
            7 => $this->flipImage(imagerotate($image, 90, 0), IMG_FLIP_HORIZONTAL),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        // If a new image was created, destroy the old one
        if ($rotated !== false && $rotated !== $image) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    /**
     * Flip an image in place and return it.
     *
     * @param   \GdImage  $image  GD image resource.
     * @param   int       $mode   IMG_FLIP_* constant.
     *
     * @return  \GdImage  The same image resource (flipped in place).
     *
     * @since   1.0.0
     */
    private function flipImage(\GdImage $image, int $mode): \GdImage
    {
        imageflip($image, $mode);

        return $image;
    }

    /**
     * Get the cache path for a specific thumbnail size.
     *
     * Utility method for use by other services to locate cached thumbnails.
     *
     * @param   int     $albumId   Album ID.
     * @param   string  $filename  Original filename.
     * @param   string  $size      Size prefix: 's', 'm', or 'l'.
     * @param   string  $format    Format: 'jpg' or 'webp'.
     *
     * @return  string  Absolute path to the cached thumbnail.
     *
     * @since   1.0.0
     */
    public static function getCachePath(int $albumId, string $filename, string $size = 'm', string $format = 'jpg'): string
    {
        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        $hash = md5($filename);
        $shard = substr($hash, 0, 2) . '/' . substr($hash, 2, 2);

        return JPATH_ROOT . '/media/com_wowgallery/cache/' . $albumId . '/' . $shard . '/' . $size . '_' . $baseName . '.' . $format;
    }

    /**
     * Get the cache URL for a specific thumbnail size.
     *
     * @param   int     $albumId   Album ID.
     * @param   string  $filename  Original filename.
     * @param   string  $size      Size prefix: 's', 'm', or 'l'.
     * @param   string  $format    Format: 'jpg' or 'webp'.
     *
     * @return  string  Relative URL to the cached thumbnail.
     *
     * @since   1.0.0
     */
    public static function getCacheUrl(int $albumId, string $filename, string $size = 'm', string $format = 'jpg'): string
    {
        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        $hash = md5($filename);
        $shard = substr($hash, 0, 2) . '/' . substr($hash, 2, 2);

        return 'media/com_wowgallery/cache/' . $albumId . '/' . $shard . '/' . $size . '_' . $baseName . '.' . $format;
    }
}

