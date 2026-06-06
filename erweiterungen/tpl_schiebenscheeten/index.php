<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;

/** @var Joomla\CMS\Document\HtmlDocument $this */

$app  = Factory::getApplication();
$doc  = $app->getDocument();

// Metadaten
$this->setHtml5(true);

// CSS laden
$this->addStyleSheet($this->baseurl . '/templates/' . $this->template . '/css/template.css');
$this->addStyleSheet('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
$this->addStyleSheet('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Source+Sans+3:wght@400;600;700&display=swap');

// Layout-Typ aus den Template-Parametern laden
$layoutType = $this->params->get('layout_type', 'default');

// Fallback: Wenn wir auf der Startseite sind und "default" gewählt wurde, erzwinge "frontpage"
$menu = $app->getMenu();
$active = $menu->getActive();
if ($active && $active == $menu->getDefault() && $layoutType == 'default') {
    $layoutType = 'frontpage';
}
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body class="site layout-<?php echo htmlspecialchars($layoutType); ?>">

    <!-- TOPBAR -->
    <?php if ($this->countModules('topbar')) : ?>
    <div class="topbar">
        <div class="container topbar-container">
            <jdoc:include type="modules" name="topbar" style="none" />
        </div>
    </div>
    <?php endif; ?>

    <!-- HEADER / NAVIGATION -->
    <header class="header">
        <div class="container header-container">
            <a href="<?php echo $this->baseurl; ?>/" class="logo">
                Bürgerschützen
            </a>
            <nav class="nav">
                <jdoc:include type="modules" name="menu" style="none" />
            </nav>
        </div>
    </header>

    <!-- SYSTEM MESSAGE -->
    <jdoc:include type="message" />

    <?php if ($layoutType == 'frontpage') : ?>
        
        <!-- === STARTSEITEN LAYOUT === -->
        <?php if ($this->countModules('hero')) : ?>
        <jdoc:include type="modules" name="hero" style="none" />
        <?php endif; ?>

        <?php if ($this->countModules('facts')) : ?>
        <jdoc:include type="modules" name="facts" style="none" />
        <?php endif; ?>
        
        <?php if ($this->countModules('welcome')) : ?>
        <jdoc:include type="modules" name="welcome" style="none" />
        <?php endif; ?>

        <?php if ($this->countModules('top-a')) : ?>
        <jdoc:include type="modules" name="top-a" style="none" />
        <?php endif; ?>

        <?php if ($this->countModules('top-b')) : ?>
        <jdoc:include type="modules" name="top-b" style="none" />
        <?php endif; ?>

        <main class="main-content container" style="display: <?php echo $this->countModules('hide-component') ? 'none' : 'block'; ?>;">
            <jdoc:include type="component" />
        </main>

        <?php if ($this->countModules('bottom-a')) : ?>
        <jdoc:include type="modules" name="bottom-a" style="none" />
        <?php endif; ?>

        <?php if ($this->countModules('bottom-b')) : ?>
        <jdoc:include type="modules" name="bottom-b" style="none" />
        <?php endif; ?>

        <?php if ($this->countModules('bottom-c')) : ?>
        <jdoc:include type="modules" name="bottom-c" style="none" />
        <?php endif; ?>

    <?php else : ?>

        <!-- === UNTERSEITEN LAYOUT === -->
        <?php if ($this->countModules('hero')) : ?>
        <div class="hero-sub">
            <div class="hero-sub-content">
                <jdoc:include type="modules" name="hero" style="none" />
            </div>
        </div>
        <?php endif; ?>

        <div class="page-wrap container">
            <?php if ($layoutType == 'fullwidth') : ?>
                <!-- LAYOUT: VOLLE BREITE -->
                <main class="content-area fullwidth-area">
                    <jdoc:include type="component" />
                </main>
            <?php else : ?>
                <!-- LAYOUT: STANDARD ODER ROTT (Mit Sidebar) -->
                <div class="layout-grid">
                    
                    <!-- MAIN CONTENT -->
                    <main class="content-area">
                        <jdoc:include type="component" />
                    </main>
                    
                    <!-- SIDEBAR -->
                    <?php if ($this->countModules('sidebar')) : ?>
                    <aside class="sidebar">
                        <jdoc:include type="modules" name="sidebar" style="none" />
                    </aside>
                    <?php endif; ?>
                    
                </div>
            <?php endif; ?>
        </div>

    <?php endif; ?>

    <!-- FOOTER -->
    <?php if ($this->countModules('footer')) : ?>
    <footer class="footer">
        <div class="container">
            <jdoc:include type="modules" name="footer" style="none" />
        </div>
    </footer>
    <?php endif; ?>

</body>
</html>
