<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_schiebenscheeten_ticker
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */
defined('_JEXEC') or die;
?>
<div class="top-news" style="display: flex; align-items: center; gap: 10px;">
    <span class="live-badge" style="background: var(--rott-1); color: var(--h-white); padding: 2px 8px; border-radius: 4px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 0.75rem; animation: pulse 2s infinite;">Live</span>
    <span class="news-text"><?php echo htmlspecialchars($tickerText, ENT_QUOTES, 'UTF-8'); ?></span>
</div>

<style>
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}
</style>
