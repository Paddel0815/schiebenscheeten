<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_schiebenscheeten_hero
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */
defined('_JEXEC') or die;
$moduleId = 'hero-countdown-' . $module->id;
?>

<div class="hero-content container" id="<?php echo $moduleId; ?>">
    <span class="hero-sub"><?php echo htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8'); ?></span>
    <h1><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>
    
    <?php if ($description) : ?>
        <p><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <?php if ($countdownDate) : ?>
    <div class="countdown" id="cd-<?php echo $module->id; ?>" style="display: flex; gap: 20px; margin-bottom: 40px;">
        <div class="cd-box" style="background: rgba(10,35,66,0.6); backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.2); padding: 15px 25px; border-radius: 8px; text-align: center;">
            <span class="cd-num" id="cd-days-<?php echo $module->id; ?>" style="font-family: var(--font-heading); font-size: 2.5rem; color: var(--h-gold); font-weight: 700; line-height: 1;">00</span>
            <span class="cd-label" style="display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; color: var(--h-silver); margin-top: 5px;">Tage</span>
        </div>
        <div class="cd-box" style="background: rgba(10,35,66,0.6); backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.2); padding: 15px 25px; border-radius: 8px; text-align: center;">
            <span class="cd-num" id="cd-hours-<?php echo $module->id; ?>" style="font-family: var(--font-heading); font-size: 2.5rem; color: var(--h-gold); font-weight: 700; line-height: 1;">00</span>
            <span class="cd-label" style="display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; color: var(--h-silver); margin-top: 5px;">Std</span>
        </div>
        <div class="cd-box" style="background: rgba(10,35,66,0.6); backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.2); padding: 15px 25px; border-radius: 8px; text-align: center;">
            <span class="cd-num" id="cd-mins-<?php echo $module->id; ?>" style="font-family: var(--font-heading); font-size: 2.5rem; color: var(--h-gold); font-weight: 700; line-height: 1;">00</span>
            <span class="cd-label" style="display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; color: var(--h-silver); margin-top: 5px;">Min</span>
        </div>
        <div class="cd-box" style="background: rgba(10,35,66,0.6); backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.2); padding: 15px 25px; border-radius: 8px; text-align: center;">
            <span class="cd-num" id="cd-secs-<?php echo $module->id; ?>" style="font-family: var(--font-heading); font-size: 2.5rem; color: var(--h-gold); font-weight: 700; line-height: 1;">00</span>
            <span class="cd-label" style="display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; color: var(--h-silver); margin-top: 5px;">Sek</span>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const countDownDate = new Date("<?php echo str_replace(' ', 'T', $countdownDate); ?>").getTime();
            const x = setInterval(function() {
                const now = new Date().getTime();
                const distance = countDownDate - now;

                if (distance < 0) {
                    clearInterval(x);
                    document.getElementById("cd-<?php echo $module->id; ?>").innerHTML = "<h3>Das Fest hat begonnen!</h3>";
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById("cd-days-<?php echo $module->id; ?>").innerHTML = days;
                document.getElementById("cd-hours-<?php echo $module->id; ?>").innerHTML = hours < 10 ? '0'+hours : hours;
                document.getElementById("cd-mins-<?php echo $module->id; ?>").innerHTML = minutes < 10 ? '0'+minutes : minutes;
                document.getElementById("cd-secs-<?php echo $module->id; ?>").innerHTML = seconds < 10 ? '0'+seconds : seconds;
            }, 1000);
        });
    </script>
    <?php endif; ?>

    <div class="hero-actions" style="display: flex; gap: 15px;">
        <?php if ($btn1Text && $btn1Link) : ?>
            <a href="<?php echo htmlspecialchars($btn1Link, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary">
                <?php echo htmlspecialchars($btn1Text, ENT_QUOTES, 'UTF-8'); ?>
            </a>
        <?php endif; ?>
        <?php if ($btn2Text && $btn2Link) : ?>
            <a href="<?php echo htmlspecialchars($btn2Link, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-outline-white">
                <?php echo htmlspecialchars($btn2Text, ENT_QUOTES, 'UTF-8'); ?>
            </a>
        <?php endif; ?>
    </div>
</div>

<style>
/* Wir ueberschreiben das Hintergrundbild dynamisch */
.hero-wrapper {
    background-image: url('<?php echo $bgImageUrl; ?>') !important;
}
</style>
