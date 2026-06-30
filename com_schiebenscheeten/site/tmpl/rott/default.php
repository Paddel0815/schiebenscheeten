<?php
\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;

// Add JavaScript for tabs
$doc = $this->document;
$doc->addScriptDeclaration("
    function openTab(tabId, event) {
        const panes = document.querySelectorAll('.tab-pane');
        panes.forEach(pane => pane.classList.remove('active'));
        
        const btns = document.querySelectorAll('.tab-btn');
        btns.forEach(btn => btn.classList.remove('active'));
        
        document.getElementById(tabId).classList.add('active');
        if (event) {
            event.currentTarget.classList.add('active');
        }
    }
");
?>

<div class="hero-sub" style="background-image: url('<?php echo isset($this->item->image_url) && !empty($this->item->image_url) ? htmlspecialchars($this->item->image_url) : 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1600'; ?>');">
    <div class="hero-sub-content">
        <h1><?php echo htmlspecialchars($this->item->title); ?></h1>
        <div class="breadcrumb">
            <a href="index.php">Startseite</a> &raquo; <a href="#">Die Rotts</a> &raquo; <span><?php echo htmlspecialchars($this->item->title); ?></span>
        </div>
    </div>
</div>

<div class="page-wrap container">
    <div class="layout-grid">
        
        <!-- LEFT: MAIN CONTENT WITH TABS -->
        <div class="content-area">
            
            <div class="tabs-header">
                <button class="tab-btn active" onclick="openTab('historie', event)">Historie</button>
                <button class="tab-btn" onclick="openTab('wuerdentraeger', event)">Würdenträger</button>
                <button class="tab-btn" onclick="openTab('koenige', event)">Könige</button>
                <button class="tab-btn" onclick="openTab('termine', event)">News & Termine</button>
            </div>

            <!-- TAB: HISTORIE -->
            <div id="historie" class="tab-pane active">
                <h2>Willkommen beim <?php echo htmlspecialchars($this->item->title); ?></h2>
                <div class="rott-description">
                    <?php echo $this->item->description; ?>
                </div>
            </div>

            <!-- TAB: WÜRDENTRÄGER -->
            <div id="wuerdentraeger" class="tab-pane">
                <h2>Unsere Würdenträger & Offiziere</h2>
                <p>Die Führung des <?php echo htmlspecialchars($this->item->title); ?> im aktuellen Schützenjahr.</p>
                
                <div class="person-grid">
                    <?php if (!empty($this->officers)) : ?>
                        <?php foreach ($this->officers as $officer) : ?>
                            <div class="person-card">
                                <i class="fa-solid fa-medal"></i>
                                <h4><?php echo htmlspecialchars($officer->firstname . ' ' . $officer->lastname); ?></h4>
                                <span><?php echo htmlspecialchars($officer->officer_rank_title); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p>Keine Offiziere für dieses Rott hinterlegt.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- TAB: KÖNIGE -->
            <div id="koenige" class="tab-pane">
                <h2>Könige aus dem <?php echo htmlspecialchars($this->item->title); ?></h2>
                <p>Unser Rott hat in seiner langen Geschichte bereits viele Schützenkönige hervorgebracht.</p>
                
                <?php if (!empty($this->kings)) : ?>
                    <ul class="fact-list" style="margin-top: 20px; max-width: 500px;">
                        <?php foreach ($this->kings as $king) : ?>
                            <li><span><?php echo htmlspecialchars($king->king_year); ?></span> <strong><?php echo htmlspecialchars($king->firstname . ' ' . $king->lastname); ?></strong></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else : ?>
                    <p>Bisher keine Könige verzeichnet.</p>
                <?php endif; ?>
            </div>

            <!-- TAB: TERMINE -->
            <div id="termine" class="tab-pane">
                <h2>Aktuelles aus dem Rott</h2>
                <p>Hier erscheinen demnächst die aktuellen Meldungen und Termine, gepflegt vom Rott-Webmaster.</p>
                <!-- Platzhalter für Phase 3 News Integration -->
            </div>

        </div>
        
        <!-- RIGHT: SIDEBAR -->
        <aside class="sidebar">
            
            <div class="sidebar-widget">
                <h3>Rott-Fakten</h3>
                <ul class="fact-list">
                    <li><span>Rott</span> <strong><?php echo htmlspecialchars($this->item->title); ?></strong></li>
                    <?php if (!empty($this->item->meeting_place)) : ?>
                        <li><span>Treffpunkt</span> <strong><?php echo htmlspecialchars($this->item->meeting_place); ?></strong></li>
                    <?php endif; ?>
                    <li><span>Mitglieder</span> <strong>-</strong></li>
                </ul>
            </div>
            
            <!-- Modulposition für WowRottfinder -->
            <div class="sidebar-widget">
                <h3>Rott-Suche</h3>
                <jdoc:include type="modules" name="sidebar-rott" style="none" />
            </div>
            
        </aside>
        
    </div>
</div>
