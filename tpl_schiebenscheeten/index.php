<?php
/**
 * @package     Joomla.Site
 * @subpackage  tpl_schiebenscheeten
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 * @license     GPL-2.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;

$app = Factory::getApplication();
$doc = $app->getDocument();

// Add Web Assets
$wa = $doc->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('tpl_schiebenscheeten');
$wa->useStyle('template.active');
$wa->useScript('template.active');

// Load Fonts
$doc->addStyleSheet('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Source+Sans+3:wght@400;600;700&display=swap');
$doc->addStyleSheet('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');

$this->setMetaData('viewport', 'width=device-width, initial-scale=1');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body>

<!-- TOPBAR -->
<?php if ($this->countModules('topbar')) : ?>
<div class="topbar">
    <div class="container">
        <jdoc:include type="modules" name="topbar" style="none" />
    </div>
</div>
<?php endif; ?>

<!-- HEADER -->
<header class="header">
    <div class="container">
        <!-- Logo -->
        <a href="<?php echo $this->baseurl; ?>/" class="logo">
            <div class="logo-crest"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="logo-text">
                <span>Harpstedter Bürgerschützen</span>
                <span>von 1509</span>
            </div>
        </a>
        
        <!-- Main Navigation -->
        <?php if ($this->countModules('menu')) : ?>
            <nav class="main-nav">
                <jdoc:include type="modules" name="menu" style="none" />
            </nav>
        <?php endif; ?>

        <!-- Mobile Burger -->
        <button class="mobile-menu-btn">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
</header>

<!-- HERO BÜHNE -->
<?php if ($this->countModules('hero')) : ?>
<section class="hero-wrapper">
    <jdoc:include type="modules" name="hero" style="none" />
</section>
<?php endif; ?>

<!-- MAIN CONTENT AREA -->
<main class="main-content">
    <div class="container">
        
        <!-- Message Queue -->
        <jdoc:include type="message" />
        
        <?php if ($this->countModules('content-top')) : ?>
            <div class="content-top">
                <jdoc:include type="modules" name="content-top" style="html5" />
            </div>
        <?php endif; ?>

        <div class="main-grid <?php echo ($this->countModules('sidebar-right')) ? 'has-sidebar' : ''; ?>">
            <!-- Component (Main View) -->
            <div class="component-wrapper">
                <jdoc:include type="component" />
            </div>

            <!-- Sidebar Right -->
            <?php if ($this->countModules('sidebar-right')) : ?>
                <aside class="sidebar-right">
                    <jdoc:include type="modules" name="sidebar-right" style="html5" />
                </aside>
            <?php endif; ?>
        </div>

        <?php if ($this->countModules('content-bottom')) : ?>
            <div class="content-bottom">
                <jdoc:include type="modules" name="content-bottom" style="html5" />
            </div>
        <?php endif; ?>

    </div>
</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-brand">
                    <div class="logo-crest"><i class="fa-solid fa-shield-halved"></i></div>
                    <p>Harpstedter Bürgerschützen von 1509 e.V.<br>Gepflegte Tradition seit über einem halben Jahrtausend.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            
            <?php if ($this->countModules('footer-1')) : ?>
            <div class="footer-col">
                <jdoc:include type="modules" name="footer-1" style="none" />
            </div>
            <?php endif; ?>
            
            <?php if ($this->countModules('footer-2')) : ?>
            <div class="footer-col">
                <jdoc:include type="modules" name="footer-2" style="none" />
            </div>
            <?php endif; ?>
            
            <?php if ($this->countModules('footer-3')) : ?>
            <div class="footer-col">
                <jdoc:include type="modules" name="footer-3" style="none" />
            </div>
            <?php endif; ?>
        </div>
        
        <div class="footer-bottom">
            &copy; <?php echo date('Y'); ?> Harpstedter Bürgerschützen von 1509. Alle Rechte vorbehalten. 
            <jdoc:include type="modules" name="footer-4" style="none" />
        </div>
    </div>
</footer>

</body>
</html>
