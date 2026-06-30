<?php
/**
 * @package     Joomla.Site
 * @subpackage  tpl_schiebenscheeten
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Uri\Uri;

if (empty($list)) {
    return;
}
?>
<div class="news-wrapper">
    <?php foreach ($list as $item) : ?>
        <?php
        $images = json_decode($item->images);
        $imageUrl = '';
        if (isset($images->image_intro) && !empty($images->image_intro)) {
            $imageUrl = htmlspecialchars($images->image_intro, ENT_COMPAT, 'UTF-8');
        } elseif (isset($images->image_fulltext) && !empty($images->image_fulltext)) {
            $imageUrl = htmlspecialchars($images->image_fulltext, ENT_COMPAT, 'UTF-8');
        } else {
            // Fallback image if none provided
            $imageUrl = Uri::root() . 'templates/tpl_schiebenscheeten/images/fallback_news.jpg';
        }
        
        // Format Date
        $date = HTMLHelper::_('date', $item->displayDate, 'd. F Y');
        
        // Prepare introtext (strip tags and limit)
        $introText = strip_tags($item->introtext);
        if (mb_strlen($introText) > 150) {
            $introText = mb_substr($introText, 0, 147) . '...';
        }
        ?>
        <article class="news-card">
            <?php if ($imageUrl) : ?>
                <div class="news-img" style="background-image: url('<?php echo $imageUrl; ?>');"></div>
            <?php endif; ?>
            <div class="news-body">
                <span class="news-meta"><?php echo $date; ?></span>
                <h3><?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?></h3>
                <p><?php echo $introText; ?></p>
                <a href="<?php echo $item->link; ?>" class="read-more">Weiterlesen <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </article>
    <?php endforeach; ?>
</div>
