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
 * Service to apply watermarks to lightbox-size images.
 *
 * Supports PNG image overlays with transparency or text-based fallback
 * watermarks. Watermarks are placed bottom-right with configurable opacity.
 * Original files are never modified; output is always a new WebP file.
 *
 * @since 1.0.0
 */
class WatermarkService
{
    /**
     * Default margin from the image edge in pixels.
     *
     * @var int
     * @since 1.0.0
     */
    private const MARGIN = 20;

    /**
     * WebP output quality.
     *
     * @var int
     * @since 1.0.0
     */
    private const WEBP_QUALITY = 85;

    /**
     * Default font size for text watermarks (in points).
     *
     * @var float
     * @since 1.0.0
     */
    private const FONT_SIZE = 16.0;

    /**
     * Apply a watermark to the source image and save to a new file.
     *
     * @param   string  $sourcePath  Absolute path to the source image.
     * @param   string  $outputPath  Absolute path for the watermarked output.
     * @param   array   $config      Configuration array with keys:
     *                               - watermark_image:   string|null  Path to PNG watermark image.
     *                               - watermark_text:    string       Fallback text watermark.
     *                               - watermark_opacity: int          Opacity 10–100 (default 50).
     *
     * @return  bool  True on success, false on failure.
     *
     * @since   1.0.0
     */
    public function apply(string $sourcePath, string $outputPath, array $config): bool
    {
        if (!extension_loaded('gd')) {
            return false;
        }

        if (!is_file($sourcePath) || !is_readable($sourcePath)) {
            return false;
        }

        try {
            $source = $this->loadImage($sourcePath);

            if ($source === null) {
                return false;
            }

            $opacity = max(10, min(100, (int) ($config['watermark_opacity'] ?? 50)));
            $watermarkImage = $config['watermark_image'] ?? null;
            $watermarkText  = $config['watermark_text'] ?? '';

            // Try image watermark first, fall back to text
            if ($watermarkImage !== null && $watermarkImage !== '' && is_file($watermarkImage)) {
                $success = $this->applyImageWatermark($source, $watermarkImage, $opacity);
            } elseif ($watermarkText !== '') {
                $success = $this->applyTextWatermark($source, $watermarkText, $opacity);
            } else {
                // No watermark configured – just save a copy
                $success = true;
            }

            if (!$success) {
                imagedestroy($source);

                return false;
            }

            // Ensure output directory exists
            $dir = dirname($outputPath);

            if (!is_dir($dir)) {
                if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
                    imagedestroy($source);

                    return false;
                }
            }

            $result = imagewebp($source, $outputPath, self::WEBP_QUALITY);
            imagedestroy($source);

            return $result;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Apply a watermark directly to a GD image resource.
     *
     * @param   \GdImage  $source  The GD image resource (modified in place).
     * @param   array     $config  Configuration array.
     *
     * @return  bool  True on success.
     *
     * @since   1.0.7
     */
    public function applyToImageResource(\GdImage $source, array $config): bool
    {
        $opacity = max(10, min(100, (int) ($config['watermark_opacity'] ?? 50)));
        $watermarkImage = $config['watermark_image'] ?? null;
        $watermarkText  = $config['watermark_text'] ?? '';

        if ($watermarkImage !== null && $watermarkImage !== '') {
            $realPath = \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\FileHelper::getSafePath($watermarkImage);
            
            if ($realPath) {
                return $this->applyImageWatermark($source, $realPath, $opacity);
            }
        }

        if ($watermarkText !== '') {
            return $this->applyTextWatermark($source, $watermarkText, $opacity);
        }

        return true;
    }

    /**
     * Overlay a PNG watermark image onto the source at bottom-right.
     *
     * @param   \GdImage  $source         Source image resource (modified in-place).
     * @param   string    $watermarkPath  Absolute path to the watermark PNG.
     * @param   int       $opacity        Opacity percentage (10–100).
     *
     * @return  bool  True on success.
     *
     * @since   1.0.0
     */
    private function applyImageWatermark(\GdImage $source, string $watermarkPath, int $opacity): bool
    {
        $info = @getimagesize($watermarkPath);

        if ($info === false) {
            return false;
        }

        $watermark = match ($info['mime'] ?? '') {
            'image/png'  => @imagecreatefrompng($watermarkPath),
            'image/gif'  => @imagecreatefromgif($watermarkPath),
            'image/webp' => @imagecreatefromwebp($watermarkPath),
            default      => null,
        };

        if ($watermark === null || $watermark === false) {
            return false;
        }

        $srcWidth  = imagesx($source);
        $srcHeight = imagesy($source);
        $wmWidth   = imagesx($watermark);
        $wmHeight  = imagesy($watermark);

        // Scale watermark if it's larger than 25% of the source width
        $maxWmWidth = (int) ($srcWidth * 0.25);

        if ($wmWidth > $maxWmWidth) {
            $scale     = $maxWmWidth / $wmWidth;
            $newWidth  = $maxWmWidth;
            $newHeight = (int) round($wmHeight * $scale);
            $scaled    = imagescale($watermark, $newWidth, $newHeight, IMG_BICUBIC);

            if ($scaled !== false) {
                imagedestroy($watermark);
                $watermark = $scaled;
                $wmWidth   = $newWidth;
                $wmHeight  = $newHeight;
            }
        }

        // Position: bottom-right with margin
        $destX = $srcWidth - $wmWidth - self::MARGIN;
        $destY = $srcHeight - $wmHeight - self::MARGIN;

        // Apply with opacity
        $alphaPercent = (int) round((100 - $opacity) * 1.27); // Convert 0–100 to 0–127

        // Use imagecopymerge for opacity blending
        if ($opacity < 100) {
            // Create a temporary canvas for opacity blending
            $temp = imagecreatetruecolor($wmWidth, $wmHeight);
            imagealphablending($temp, false);
            imagesavealpha($temp, true);

            // Copy source region to temp
            imagecopy($temp, $source, 0, 0, $destX, $destY, $wmWidth, $wmHeight);

            // Blend watermark onto temp
            imagealphablending($temp, true);
            imagecopy($temp, $watermark, 0, 0, 0, 0, $wmWidth, $wmHeight);

            // Merge temp back with opacity
            imagecopymerge($source, $temp, $destX, $destY, 0, 0, $wmWidth, $wmHeight, $opacity);
            imagedestroy($temp);
        } else {
            imagealphablending($source, true);
            imagecopy($source, $watermark, $destX, $destY, 0, 0, $wmWidth, $wmHeight);
        }

        imagedestroy($watermark);

        return true;
    }

    /**
     * Render a text watermark onto the source image at bottom-right.
     *
     * Uses GD's built-in font if no TrueType font is available, or a bundled
     * TTF font for higher quality rendering with shadow effect.
     *
     * @param   \GdImage  $source   Source image resource (modified in-place).
     * @param   string    $text     Watermark text.
     * @param   int       $opacity  Opacity percentage (10–100).
     *
     * @return  bool  True on success.
     *
     * @since   1.0.0
     */
    private function applyTextWatermark(\GdImage $source, string $text, int $opacity): bool
    {
        $srcWidth  = imagesx($source);
        $srcHeight = imagesy($source);
        $alpha     = (int) round((100 - $opacity) * 1.27); // 0 = opaque, 127 = transparent

        // Handle entities and common mojibake
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        // If double encoded UTF-8 slipped in (e.g., Â© instead of ©)
        $text = str_replace(['Â©', 'Ã¤', 'Ã¶', 'Ã¼', 'Ã„', 'Ã–', 'Ãœ', 'ÃŸ'], ['©', 'ä', 'ö', 'ü', 'Ä', 'Ö', 'Ü', 'ß'], $text);

        // Try to find a usable TrueType font
        $fontPath = $this->findFont();

        if ($fontPath !== null && function_exists('imagettftext')) {
            return $this->applyTtfText($source, $text, $fontPath, $alpha, $srcWidth, $srcHeight);
        }

        // Fallback: use GD built-in fonts
        return $this->applyBuiltinText($source, $text, $alpha, $srcWidth, $srcHeight);
    }

    /**
     * Apply text watermark using a TrueType font.
     *
     * @param   \GdImage  $source     Source image resource.
     * @param   string    $text       Watermark text.
     * @param   string    $fontPath   Path to TTF font file.
     * @param   int       $alpha      Alpha value (0–127).
     * @param   int       $srcWidth   Source image width.
     * @param   int       $srcHeight  Source image height.
     *
     * @return  bool
     *
     * @since   1.0.0
     */
    private function applyTtfText(\GdImage $source, string $text, string $fontPath, int $alpha, int $srcWidth, int $srcHeight): bool
    {
        // Scale font size relative to image width
        $fontSize = max(12.0, min(self::FONT_SIZE, $srcWidth * 0.02));

        // Measure text bounding box
        $bbox = @imagettfbbox($fontSize, 0, $fontPath, $text);

        if ($bbox === false) {
            return $this->applyBuiltinText($source, $text, $alpha, $srcWidth, $srcHeight);
        }

        $textWidth  = abs($bbox[2] - $bbox[0]);
        $textHeight = abs($bbox[7] - $bbox[1]);

        $x = $srcWidth - $textWidth - self::MARGIN;
        $y = $srcHeight - self::MARGIN;

        // Shadow colour (dark, semi-transparent)
        $shadow = imagecolorallocatealpha($source, 0, 0, 0, (int) ($alpha * 0.6));

        // Text colour (white, with configured alpha)
        $white = imagecolorallocatealpha($source, 255, 255, 255, $alpha);

        // Draw shadow offset by 2px
        imagealphablending($source, true);
        imagettftext($source, $fontSize, 0, $x + 2, $y + 2, $shadow, $fontPath, $text);

        // Draw main text
        imagettftext($source, $fontSize, 0, $x, $y, $white, $fontPath, $text);

        return true;
    }

    /**
     * Apply text watermark using GD built-in font (fallback).
     *
     * @param   \GdImage  $source     Source image resource.
     * @param   string    $text       Watermark text.
     * @param   int       $alpha      Alpha value (0–127).
     * @param   int       $srcWidth   Source image width.
     * @param   int       $srcHeight  Source image height.
     *
     * @return  bool
     *
     * @since   1.0.0
     */
    private function applyBuiltinText(\GdImage $source, string $text, int $alpha, int $srcWidth, int $srcHeight): bool
    {
        $font = 5; // Largest built-in font

        // Replace common entities and Mojibake artifacts
        $text = str_replace(['©', '&copy;', '&#169;', 'Â©'], '(c) ', $text);

        if (function_exists('mb_convert_encoding')) {
            // Most GD built-in fonts on Linux expect Latin1 (ISO-8859-1)
            $text = mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
        } elseif (function_exists('utf8_decode')) {
            $text = utf8_decode($text);
        }

        // Clean up any remaining non-printable or weird characters that GD can't render (keep printable ASCII and Latin1)
        $text = preg_replace('/[^\x20-\x7E\xA0-\xFF]/', '', $text);

        $charWidth  = imagefontwidth($font);
        $charHeight = imagefontheight($font);
        $textWidth  = $charWidth * strlen($text);

        $x = $srcWidth - $textWidth - self::MARGIN;
        $y = $srcHeight - $charHeight - self::MARGIN;

        // Shadow
        $shadow = imagecolorallocatealpha($source, 0, 0, 0, (int) ($alpha * 0.6));
        imagestring($source, $font, $x + 1, $y + 1, $text, $shadow);

        // Main text
        $white = imagecolorallocatealpha($source, 255, 255, 255, $alpha);
        imagestring($source, $font, $x, $y, $text, $white);

        return true;
    }

    /**
     * Attempt to locate a TrueType font file.
     *
     * @return  string|null  Path to a TTF font or null if not found.
     *
     * @since   1.0.0
     */
    private function findFont(): ?string
    {
        // Check for a bundled font in the component's media folder
        $candidates = [
            JPATH_ROOT . '/media/com_wowgallery/fonts/watermark.ttf',
            dirname(__DIR__, 2) . '/media/fonts/watermark.ttf',
            JPATH_ROOT . '/media/vendor/joomla-custom-elements/css/min/fontawesome-webfont.ttf', // J4 fallback (icons mostly but might render some text)
            JPATH_ROOT . '/media/system/fonts/NotoSans-Regular.ttf', // Legacy
        ];

        // Add common system font paths
        if (PHP_OS_FAMILY === 'Windows') {
            $candidates[] = 'C:/Windows/Fonts/arial.ttf';
        } else {
            $candidates[] = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
            $candidates[] = '/usr/share/fonts/TTF/DejaVuSans.ttf';
        }

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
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

        $image = match ($info['mime'] ?? '') {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png'  => @imagecreatefrompng($path),
            'image/gif'  => @imagecreatefromgif($path),
            'image/webp' => @imagecreatefromwebp($path),
            default      => null,
        };

        if ($image === false) {
            return null;
        }

        if ($image !== null) {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
        }

        return $image;
    }
}
