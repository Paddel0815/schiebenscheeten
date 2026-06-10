<?php
\defined('_JEXEC') or die;

use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

HTMLHelper::_('stylesheet', 'com_wowgallery/wowgallery.min.css', ['version' => 'auto', 'relative' => true]);

$columns = $this->params->get('overview_columns', 3);
$colClass = 'col-md-12 col-lg-' . max(1, floor(12 / $columns));
?>
<div class="item-page wowgallery-overview">
    <?php if ($this->params->get('show_page_heading')) : ?>
        <div class="page-header">
            <h1 class="page-title"><?php echo $this->escape($this->params->get('page_heading')); ?></h1>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($this->items as $item) : ?>
            <div class="<?php echo $colClass; ?>">
                <div class="card h-100 shadow-sm border-0 wowgallery-album-card" style="transition: transform 0.2s;">
                    <a href="<?php echo Route::_('index.php?option=com_wowgallery&view=album&id=' . (int) $item->id); ?>" class="text-decoration-none">
                        <?php 
                        $coverSrc = $item->cover_image;
                        
                        // F-031: Security / XSS Prevention for cover images using a whitelist
                        if (!empty($coverSrc)) {
                            $lowerSrc = strtolower(trim($coverSrc));
                            $isSafe = false;
                            
                            if (str_starts_with($lowerSrc, 'http://') || str_starts_with($lowerSrc, 'https://')) {
                                $isSafe = true;
                            } elseif (str_starts_with($lowerSrc, 'media/') || str_starts_with($lowerSrc, 'images/') || str_starts_with($lowerSrc, '/media/') || str_starts_with($lowerSrc, '/images/')) {
                                $isSafe = true;
                            } elseif (strpos($coverSrc, '/') === false) {
                                // Just a filename, which is combined with folder_path later
                                $isSafe = true;
                            }
                            
                            if (!$isSafe) {
                                $coverSrc = '';
                            }
                        }

                        if (!empty($coverSrc)) {
                            if (strpos($coverSrc, '/') === false && !empty($item->folder_path)) {
                                $coverSrc = \Joomla\CMS\Uri\Uri::root() . $item->folder_path . '/' . $coverSrc;
                            } elseif (!preg_match('/^https?:\/\//', $coverSrc)) {
                                $coverSrc = \Joomla\CMS\Uri\Uri::root() . ltrim($coverSrc, '/');
                            }
                        } else {
                            $noCoverText = rawurlencode(Text::_('COM_WOWGALLERY_NO_COVER'));
                            $coverSrc = "data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100%25' height='100%25'%3E%3Crect width='100%25' height='100%25' fill='%23f8f9fa'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-size='16px' fill='%236c757d'%3E{$noCoverText}%3C/text%3E%3C/svg%3E";
                        }
                        ?>
                        <img src="<?php echo $this->escape($coverSrc); ?>" class="card-img-top" alt="<?php echo $this->escape($item->title); ?>" style="height: 250px; object-fit: cover;">
                        
                        <div class="card-body bg-light">
                            <h5 class="card-title text-dark mb-1"><?php echo $this->escape($item->title); ?></h5>
                            <?php if ($this->params->get('show_image_count', 1)) : ?>
                                <p class="card-text text-muted small mb-0">
                                    <?php echo Text::sprintf('COM_WOWGALLERY_IMAGE_COUNT_LABEL', (int) $item->image_count); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.wowgallery-album-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
</style>
