<?php
\defined('_JEXEC') or die;

use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;
?>

<div class="hero-sub" style="background-image: url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1600');">
    <div class="hero-sub-content">
        <h1>Webmaster Zentrale</h1>
        <div class="breadcrumb">
            <a href="index.php">Startseite</a> &raquo; <span><?php echo htmlspecialchars($this->rott->title); ?> Dashboard</span>
        </div>
    </div>
</div>

<div class="page-wrap container">
    
    <div style="text-align: center; margin-bottom: 50px;">
        <h2>Willkommen, Webmaster vom <?php echo htmlspecialchars($this->rott->title); ?>!</h2>
        <p style="color: var(--h-text-light); font-size: 1.1rem; max-width: 600px; margin: 0 auto;">Hier können Sie alle Inhalte Ihres Rotts verwalten. Wählen Sie einfach aus, was Sie erstellen oder bearbeiten möchten.</p>
    </div>

    <div class="facts" style="margin-top: 0;">
        <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            
            <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=rottedit&id=' . $this->rott->id); ?>" class="fact-item" style="text-decoration: none; display: block; transition: transform 0.3s; padding: 30px;">
                <i class="fa-solid fa-shield-halved" style="font-size: 3rem; margin-bottom: 20px;"></i>
                <h3>Historie &amp; Wappen</h3>
                <p>Willkommenstext anpassen</p>
            </a>

            <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=rottnewsedit&rott_id=' . $this->rott->id . '&type=event'); ?>" class="fact-item" style="text-decoration: none; display: block; transition: transform 0.3s; padding: 30px; border-top: 4px solid var(--h-blue);">
                <i class="fa-solid fa-calendar-plus" style="font-size: 3rem; margin-bottom: 20px; color: var(--h-blue);"></i>
                <h3 style="color: var(--h-blue);">Neuen Termin</h3>
                <p>Datum &amp; Ort eintragen</p>
            </a>

            <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=rottnewsedit&rott_id=' . $this->rott->id . '&type=news'); ?>" class="fact-item" style="text-decoration: none; display: block; transition: transform 0.3s; padding: 30px; border-top: 4px solid var(--rott-1);">
                <i class="fa-solid fa-newspaper" style="font-size: 3rem; margin-bottom: 20px; color: var(--rott-1);"></i>
                <h3 style="color: var(--h-blue);">Neue News</h3>
                <p>Bericht oder Info posten</p>
            </a>

        </div>
    </div>

    <div class="content-area" style="margin-top: 50px;">
        <h3>Ihre bisherigen Einträge</h3>
        
        <?php if (empty($this->items)) : ?>
            <p>Sie haben noch keine News oder Termine veröffentlicht.</p>
        <?php else : ?>
            <div style="background: var(--h-white); border: 1px solid var(--h-silver); border-radius: 8px; overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--h-bg); border-bottom: 2px solid var(--h-silver); text-align: left;">
                            <th style="padding: 15px;">Typ</th>
                            <th style="padding: 15px;">Titel</th>
                            <th style="padding: 15px;">Datum</th>
                            <th style="padding: 15px; text-align: right;">Aktion</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->items as $item) : ?>
                            <tr style="border-bottom: 1px solid var(--h-silver);">
                                <td style="padding: 15px;">
                                    <?php if ($item->type === 'event') : ?>
                                        <span style="background: var(--h-blue); color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; text-transform: uppercase; font-weight: bold;">Termin</span>
                                    <?php else : ?>
                                        <span style="background: var(--rott-1); color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; text-transform: uppercase; font-weight: bold;">News</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 15px; font-weight: 600; color: var(--h-blue);">
                                    <?php echo htmlspecialchars($item->title); ?>
                                </td>
                                <td style="padding: 15px; color: var(--h-text-light);">
                                    <?php echo $item->type === 'event' ? HTMLHelper::_('date', $item->event_date, 'd.m.Y H:i') : HTMLHelper::_('date', $item->created_at, 'd.m.Y'); ?>
                                </td>
                                <td style="padding: 15px; text-align: right;">
                                    <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=rottnewsedit&id=' . $item->id . '&rott_id=' . $this->rott->id . '&type=' . $item->type); ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;"><i class="fa-solid fa-pen"></i> Bearbeiten</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>
