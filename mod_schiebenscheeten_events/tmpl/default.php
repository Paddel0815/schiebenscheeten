<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_schiebenscheeten_events
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */
defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
?>
<div class="sidebar-widget widget-termine" style="background: var(--h-white); border-radius: 8px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 30px; border-top: 4px solid var(--h-blue);">
    <h3 style="font-family: var(--font-heading); color: var(--h-blue); font-size: 1.5rem; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-regular fa-calendar-days" style="color: var(--h-gold);"></i> Nächste Termine
    </h3>
    
    <?php if (empty($events)) : ?>
        <p style="color: var(--h-text-light);">Derzeit stehen keine Termine an.</p>
    <?php else : ?>
        <ul class="termine-list" style="list-style: none; padding: 0; margin: 0;">
            <?php foreach ($events as $event) : ?>
                <?php
                    $date = new DateTime($event->event_date);
                    $day = $date->format('d');
                    $month = HTMLHelper::_('date', $event->event_date, 'M');
                ?>
                <li style="display: flex; gap: 15px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--h-silver);">
                    <div class="termin-date" style="background: var(--h-bg); border: 1px solid var(--h-silver); border-radius: 4px; padding: 8px; text-align: center; min-width: 60px;">
                        <span class="day" style="display: block; font-size: 1.2rem; font-weight: 700; color: var(--h-blue); line-height: 1;"><?php echo $day; ?>.</span>
                        <span class="month" style="display: block; font-size: 0.8rem; text-transform: uppercase; color: var(--h-gold); font-weight: 600; margin-top: 4px;"><?php echo $month; ?></span>
                    </div>
                    <div class="termin-info" style="flex: 1;">
                        <h4 style="font-size: 1rem; color: var(--h-text); margin-bottom: 5px;"><?php echo htmlspecialchars($event->title, ENT_QUOTES, 'UTF-8'); ?></h4>
                        <?php if ($event->location) : ?>
                            <span class="termin-time" style="display: block; font-size: 0.85rem; color: var(--h-text-light);">
                                <i class="fa-solid fa-location-dot" style="margin-right: 5px;"></i> <?php echo htmlspecialchars($event->location, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <a href="#" class="btn btn-outline" style="width: 100%; margin-top: 10px; font-size: 0.85rem; padding: 8px;">Alle Termine</a>
    <?php endif; ?>
</div>
