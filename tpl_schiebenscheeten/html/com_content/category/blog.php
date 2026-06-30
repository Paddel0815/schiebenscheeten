<?php
/**
 * @package     Joomla.Site
 * @subpackage  tpl_schiebenscheeten
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Content\Site\Helper\RouteHelper as ContentHelperRoute;
use Joomla\CMS\Router\Route;

$app = Factory::getApplication();
$this->category = $this->category ?? $this->get('Category');
$this->items = $this->items ?? $this->get('Items');
?>
<section class="section">
    <div class="container">
        
        <?php if ($this->params->get('show_page_heading')) : ?>
            <div class="section-header">
                <h1 style="color: var(--h-blue); font-size: 3rem; margin-bottom: 20px;">
                    <?php echo $this->escape($this->params->get('page_heading')); ?>
                </h1>
                <div class="section-divider" style="margin: 0 auto 40px auto;"></div>
            </div>
        <?php endif; ?>

        <?php if ($this->params->get('show_category_title', 1) && !$this->params->get('show_page_heading')) : ?>
            <div class="section-header">
                <h2 style="color: var(--h-blue); font-size: 3rem; margin-bottom: 20px;">
                    <?php echo $this->category->title; ?>
                </h2>
                <div class="section-divider" style="margin: 0 auto 40px auto;"></div>
            </div>
        <?php endif; ?>

        <div class="news-wrapper" style="display: grid; grid-template-columns: 1fr; gap: 30px;">
            <?php foreach ($this->items as $item) : ?>
                <?php
                $images = json_decode($item->images);
                $imageUrl = '';
                if (isset($images->image_intro) && !empty($images->image_intro)) {
                    $imageUrl = htmlspecialchars($images->image_intro, ENT_COMPAT, 'UTF-8');
                } elseif (isset($images->image_fulltext) && !empty($images->image_fulltext)) {
                    $imageUrl = htmlspecialchars($images->image_fulltext, ENT_COMPAT, 'UTF-8');
                } else {
                    $imageUrl = Uri::root() . 'templates/tpl_schiebenscheeten/images/fallback_news.jpg';
                }
                
                $date = HTMLHelper::_('date', $item->displayDate, 'd. F Y');
                
                $introText = strip_tags($item->introtext);
                if (mb_strlen($introText) > 200) {
                    $introText = mb_substr($introText, 0, 197) . '...';
                }
                
                $link = Route::_(ContentHelperRoute::getArticleRoute($item->slug, $item->catid, $item->language));
                ?>
                <article class="news-card" style="display: flex; flex-direction: row; background: var(--h-white); border: 1px solid var(--h-silver); border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); min-height: 250px;">
                    
                    <?php if ($imageUrl) : ?>
                        <div class="news-img" style="flex: 0 0 40%; background-image: url('<?php echo $imageUrl; ?>'); background-size: cover; background-position: center;"></div>
                    <?php endif; ?>
                    
                    <div class="news-body" style="padding: 30px; display: flex; flex-direction: column; justify-content: center; flex: 1;">
                        <span class="news-meta" style="font-size: 0.85rem; color: var(--h-gold); font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; display: block;">
                            <?php echo $date; ?>
                        </span>
                        
                        <h3 style="font-size: 1.6rem; margin-bottom: 15px; color: var(--h-blue); font-family: var(--font-heading);">
                            <?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>
                        </h3>
                        
                        <p style="font-size: 1rem; color: var(--h-text-light); line-height: 1.6; margin-bottom: 25px;">
                            <?php echo $introText; ?>
                        </p>
                        
                        <a href="<?php echo $link; ?>" class="read-more" style="color: var(--h-blue); font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; margin-top: auto;">
                            Weiterlesen <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        
    </div>
</section>
