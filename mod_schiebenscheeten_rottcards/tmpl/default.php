<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_schiebenscheeten_rottcards
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */
defined('_JEXEC') or die;
use Joomla\CMS\Router\Route;
?>
<div class="rotts-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-top: 40px;">
    <?php foreach ($rotts as $rott) : ?>
        <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=rott&id=' . $rott['id']); ?>" class="rott-card rott-<?php echo $rott['id']; ?>" style="display: block; background: var(--h-white); border-top: 4px solid <?php echo $rott['color']; ?>; border-radius: 8px; padding: 30px 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-decoration: none; transition: transform 0.3s, box-shadow 0.3s; position: relative; overflow: hidden;">
            <div class="rott-icon" style="width: 60px; height: 60px; background: <?php echo $rott['color']; ?>; color: var(--h-white); font-family: var(--font-heading); font-size: 1.8rem; font-weight: 700; display: flex; align-items: center; justify-content: center; border-radius: 50%; margin: 0 auto 20px;">
                <?php echo $rott['id']; ?>.
            </div>
            <h3 style="font-family: var(--font-heading); font-size: 1.5rem; color: var(--h-blue); margin-bottom: 10px;">
                <?php echo $rott['title']; ?>
            </h3>
            <span class="rott-sub" style="display: block; font-size: 0.9rem; color: <?php echo $rott['color']; ?>; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">
                <?php echo $rott['sub']; ?>
            </span>
            <p style="color: var(--h-text-light); font-size: 0.95rem; line-height: 1.6;">
                <?php echo $rott['desc']; ?>
            </p>
        </a>
    <?php endforeach; ?>
</div>

<style>
.rott-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}
</style>
