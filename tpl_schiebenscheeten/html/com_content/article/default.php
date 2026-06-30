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
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$params = $this->item->params;
$images = json_decode($this->item->images);
$urls   = json_decode($this->item->urls);
$canEdit = $this->item->params->get('access-edit');
?>
<section class="section welcome-section article-page">
    <div class="container">
        
        <?php if ($this->params->get('show_title')) : ?>
            <div class="section-header">
                <h1 itemprop="headline" class="article-title" style="color: var(--h-blue); font-size: 3rem; margin-bottom: 20px;">
                    <?php echo $this->escape($this->item->title); ?>
                </h1>
                <div class="section-divider" style="margin: 0 auto 30px auto;"></div>
            </div>
        <?php endif; ?>

        <?php if ($canEdit) : ?>
            <div class="btn-group pull-right">
                <?php echo LayoutHelper::render('joomla.content.icons', array('params' => $params, 'item' => $this->item, 'print' => false)); ?>
            </div>
        <?php endif; ?>

        <!-- Full Image -->
        <?php if (isset($images->image_fulltext) && !empty($images->image_fulltext)) : ?>
            <div class="article-image" style="margin-bottom: 30px; border-radius: 8px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <img src="<?php echo htmlspecialchars($images->image_fulltext, ENT_COMPAT, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($images->image_fulltext_alt, ENT_COMPAT, 'UTF-8'); ?>" style="width: 100%; height: auto; display: block;" itemprop="image" />
            </div>
        <?php endif; ?>

        <div class="article-content" itemprop="articleBody" style="font-size: 1.1rem; line-height: 1.8; color: var(--h-text);">
            <?php echo $this->item->text; ?>
        </div>
        
    </div>
</section>
