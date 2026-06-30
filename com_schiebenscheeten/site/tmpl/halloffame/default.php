<?php
\defined('_JEXEC') or die;
use Joomla\CMS\Uri\Uri;

// Placeholder Image
$placeholderImg = Uri::root() . 'media/com_schiebenscheeten/images/placeholder_portrait.jpg';
?>

<style>
    /* Harpstedter Farbpalette */
    :root {
        --h-blue: #0A2342;
        --h-blue-light: #173f70;
        --h-gold: #C5A059;
        --h-gold-light: #DFBE7B;
        --h-silver: #E0E6ED;
        --h-white: #FFFFFF;
        --h-bg: #F8F9FA;
        --h-text: #2C3E50;
        --h-text-light: #6C7A89;
        --font-heading: 'Playfair Display', serif;
        --font-body: 'Source Sans 3', sans-serif;
    }

    .hall-of-fame-wrap { background: var(--h-bg); color: var(--h-text); font-family: var(--font-body); padding-bottom: 50px;}

    /* ═══ HERO ═══ */
    .hof-hero { text-align: center; padding: 60px 20px 50px; border-bottom: 2px solid rgba(10,35,66,0.1); margin-bottom: 40px; }
    .hero-label { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 4px; color: var(--h-gold); margin-bottom: 20px; font-weight: 700; }

    .hero-plaque {
        width: 220px; height: 285px;
        margin: 0 auto 25px;
        border-radius: 8px; overflow: hidden;
        border: 3px solid var(--h-gold); background: var(--h-white);
        cursor: pointer;
        transition: transform 0.3s ease, border-color 0.3s, box-shadow 0.3s;
        box-shadow: 0 15px 35px rgba(10,35,66,0.1);
    }
    .hero-plaque:hover { transform: scale(1.05); box-shadow: 0 20px 40px rgba(10,35,66,0.2); }
    .hero-plaque img { width: 100%; height: 100%; object-fit: cover; display: block; }

    .hero-year { font-family: 'Cinzel Decorative', cursive; font-size: 3.5rem; color: var(--h-gold); line-height: 1; text-shadow: 1px 1px 2px rgba(0,0,0,0.05); }
    .hero-name { font-family: var(--font-heading); font-size: 2rem; color: var(--h-blue); margin-top: 8px; font-weight: 700; }
    .hero-title { font-family: var(--font-heading); font-size: 1.1rem; color: var(--h-text-light); font-style: italic; margin-top: 5px; }

    /* ═══ SECTION ═══ */
    .section-header { text-align: center; padding: 0 20px 30px; }
    .section-header h1 { font-family: 'Cinzel Decorative', cursive; font-size: clamp(1.8rem, 4vw, 3rem); color: var(--h-gold); letter-spacing: 2px; }
    .section-header p { font-family: var(--font-heading); font-size: 1.1rem; color: var(--h-text-light); font-style: italic; margin-top: 6px; }

    /* ═══ CONTAINER ═══ */
    .hof-container { position: relative; max-width: 860px; margin: 0 auto 100px; padding: 0 20px; }
    .chain-line { position: absolute; left: 50%; top: 0; bottom: 0; width: 3px; background: var(--h-silver); transform: translateX(-50%); z-index: 1; opacity: 0.8; }

    /* ═══ AKKORDEON ═══ */
    .era { position: relative; margin-bottom: 12px; z-index: 10; }
    .era-btn { display: block; width: 280px; margin: 0 auto; padding: 16px 20px; background: var(--h-white); border: 2px solid var(--h-gold); border-radius: 4px; text-align: center; cursor: pointer; position: relative; z-index: 20; transition: background 0.2s, transform 0.2s, box-shadow 0.2s; box-shadow: 0 4px 10px rgba(10,35,66,0.05); }
    .era-btn:hover, .era.open .era-btn { background: var(--h-bg); transform: translateY(-2px); box-shadow: 0 6px 15px rgba(10,35,66,0.1); }
    .era-btn h2 { font-family: 'Cinzel Decorative', cursive; font-size: 1.25rem; color: var(--h-blue); margin: 0; }
    .era-btn .arrow { display: inline-block; margin-top: 3px; font-size: 0.8rem; color: var(--h-gold); transition: transform 0.3s; }
    .era.open .era-btn .arrow { transform: rotate(180deg); }
    .era-panel { display: grid; grid-template-rows: 0fr; transition: grid-template-rows 0.45s ease; }
    .era.open .era-panel { grid-template-rows: 1fr; }
    .era-panel-inner { overflow: hidden; }
    .entries { padding: 35px 0 15px; }

    /* ═══ KÖNIGS-REIHE ═══ */
    .king-row {
        display: grid; grid-template-columns: 1fr 140px 1fr;
        align-items: center; margin-bottom: 35px;
        opacity: 0; transform: translateY(15px);
        transition: opacity 0.4s, transform 0.4s;
    }
    .era.open .king-row { opacity: 1; transform: translateY(0); }
    /* Delay für die ersten paar Reihen, danach alle gleich */
    .era.open .king-row:nth-child(1) { transition-delay: 0.05s; }
    .era.open .king-row:nth-child(2) { transition-delay: 0.1s; }
    .era.open .king-row:nth-child(3) { transition-delay: 0.15s; }
    .era.open .king-row:nth-child(n+4) { transition-delay: 0.2s; }

    .col-l { text-align: right; padding-right: 22px; }
    .col-c { display: flex; justify-content: center; z-index: 10; }
    .col-r { text-align: left; padding-left: 22px; }

    /* ═══ THUMBNAIL ═══ */
    .plaque-thumb {
        width: 110px; height: 145px;
        border-radius: 6px; overflow: hidden;
        border: 2px solid var(--h-silver); background: var(--h-white);
        cursor: pointer;
        transition: transform 0.3s ease, border-color 0.3s, box-shadow 0.3s;
        box-shadow: 0 5px 15px rgba(10,35,66,0.08);
    }
    .plaque-thumb:hover { transform: scale(1.08); border-color: var(--h-gold); box-shadow: 0 10px 25px rgba(10,35,66,0.15); }
    .plaque-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }

    /* ═══ TEXT ═══ */
    .yr { font-family: 'Cinzel Decorative', cursive; font-size: 2rem; color: var(--h-gold); line-height: 1; margin-bottom: 4px; text-shadow: 1px 1px 2px rgba(0,0,0,0.05); }
    .nm { font-family: var(--font-heading); font-size: 1.2rem; color: var(--h-blue); font-weight: 600; transition: color 0.3s; }
    .king-row:hover .nm { color: var(--h-gold); }

    /* ═══════════════════════════════════════
       LIGHTBOX – Fly-In Animation
       ═══════════════════════════════════════ */
    .lightbox-bg {
        position: fixed; inset: 0;
        background: rgba(0,0,0,0);
        z-index: 999; pointer-events: none;
        transition: background 0.4s ease;
    }
    .lightbox-bg.active { background: rgba(0,0,0,0.88); pointer-events: all; }

    .lightbox-close {
        position: fixed; top: 20px; right: 25px;
        font-size: 2.5rem; color: var(--h-white); cursor: pointer;
        background: none; border: none; line-height: 1;
        z-index: 1002; opacity: 0; pointer-events: none;
        transition: opacity 0.3s 0.2s, transform 0.2s;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }
    .lightbox-bg.active ~ .lightbox-close { opacity: 1; pointer-events: all; }
    .lightbox-close:hover { transform: scale(1.2); }

    .fly-card {
        position: fixed; z-index: 1001; pointer-events: none;
        border-radius: 8px; overflow: visible;
        transition: top 0.5s cubic-bezier(0.4, 0, 0.2, 1), left 0.5s cubic-bezier(0.4, 0, 0.2, 1),
                    width 0.5s cubic-bezier(0.4, 0, 0.2, 1), height 0.5s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s;
        opacity: 0; perspective: 1200px;
    }
    .fly-card.visible { opacity: 1; pointer-events: all; }

    .fly-card-inner {
        width: 100%; height: 100%; position: relative;
        transform-style: preserve-3d;
        transition: transform 0.9s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .fly-card.flipped .fly-card-inner { transform: rotateY(180deg); }

    .fly-card-front, .fly-card-back {
        position: absolute; width: 100%; height: 100%;
        backface-visibility: hidden; -webkit-backface-visibility: hidden;
        border-radius: 8px; overflow: hidden;
        border: 3px solid var(--h-gold); background: var(--h-white);
        box-shadow: 0 25px 50px rgba(0,0,0,0.3);
    }
    .fly-card-back { transform: rotateY(180deg); }
    .fly-card-front img, .fly-card-back img { width: 100%; height: 100%; object-fit: cover; display: block; }

    .lightbox-info {
        position: fixed; bottom: 40px; left: 50%; transform: translateX(-50%) translateY(20px);
        text-align: center; z-index: 1001; opacity: 0; pointer-events: none;
        transition: opacity 0.4s 0.3s, transform 0.4s 0.3s;
        background: var(--h-white); padding: 20px 40px; border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    .lightbox-bg.active ~ .lightbox-info { opacity: 1; transform: translateX(-50%) translateY(0); pointer-events: all; }
    .lb-yr { font-family: 'Cinzel Decorative', cursive; font-size: 2.5rem; color: var(--h-gold); line-height: 1; margin-bottom: 5px; text-shadow: 1px 1px 2px rgba(0,0,0,0.05); }
    .lb-nm { font-family: var(--font-heading); font-size: 1.8rem; color: var(--h-blue); font-weight: 700; margin-top: 5px; }
    .lightbox-hint { font-size: 0.8rem; color: var(--h-gold-light); margin-top: 12px; opacity: 0.6; }

    @media (max-width: 640px) {
        .king-row { grid-template-columns: 1fr; justify-items: center; text-align: center; gap: 8px; }
        .col-l, .col-r { text-align: center; padding: 0; }
        .col-l { order: 2; } .col-c { order: 1; } .col-r { order: 2; }
        .chain-line { display: none; }
        .hero-plaque { width: 180px; height: 235px; }
        .hero-year { font-size: 2.5rem; } .hero-name { font-size: 1.5rem; }
    }
</style>

<div class="hall-of-fame-wrap">
    <!-- ═══ HERO ═══ -->
    <?php if ($this->currentKing) : 
        $fullName = $this->currentKing->firstname . ' ' . $this->currentKing->lastname;
        $frontImg = !empty($this->currentKing->plaque_front_url) ? $this->currentKing->plaque_front_url : $placeholderImg;
        $backImg  = !empty($this->currentKing->plaque_back_url) ? $this->currentKing->plaque_back_url : $frontImg;
    ?>
    <div class="hof-hero">
        <div class="hero-label">Amtierender Bürgerschützenkönig</div>
        <div class="hero-plaque" onclick="openLightbox(this)"
            data-front="<?php echo htmlspecialchars($frontImg); ?>"
            data-back="<?php echo htmlspecialchars($backImg); ?>"
            data-year="<?php echo htmlspecialchars($this->currentKing->king_year); ?>" data-name="<?php echo htmlspecialchars($fullName); ?>">
            <img src="<?php echo htmlspecialchars($frontImg); ?>" alt="<?php echo htmlspecialchars($this->currentKing->king_year); ?>">
        </div>
        <div class="hero-year"><?php echo htmlspecialchars($this->currentKing->king_year); ?></div>
        <div class="hero-name"><?php echo htmlspecialchars($fullName); ?></div>
        <div class="hero-title">Bürgerschützenkönig der Harpstedter Bürgerschützen</div>
    </div>
    <?php endif; ?>

    <!-- ═══ EHRENTAFEL ═══ -->
    <div class="section-header">
        <h1>Ehrentafel</h1>
        <p>Die Schützenkönige von Harpstedt seit 1509</p>
    </div>

    <div class="hof-container">
        <div class="chain-line"></div>

        <?php foreach ($this->eras as $key => $era) : ?>
            <?php if (empty($era['kings'])) continue; ?>
            
            <div class="era <?php echo $key === '21' ? 'open' : ''; ?>">
                <div class="era-btn" onclick="this.parentElement.classList.toggle('open')">
                    <h2><?php echo htmlspecialchars($era['title']); ?></h2><span class="arrow">▼</span>
                </div>
                <div class="era-panel">
                    <div class="era-panel-inner">
                        <div class="entries">
                            <?php 
                            $index = 0;
                            foreach ($era['kings'] as $king) : 
                                $fullName = trim($king->firstname . ' ' . $king->lastname);
                                $isLeft = ($index % 2 === 0);
                                $frontImg = !empty($king->plaque_front_url) ? $king->plaque_front_url : $placeholderImg;
                                $backImg  = !empty($king->plaque_back_url) ? $king->plaque_back_url : $frontImg;
                            ?>
                                <div class="king-row">
                                    <div class="col-l">
                                        <?php if ($isLeft) : ?>
                                            <div class="yr"><?php echo htmlspecialchars($king->king_year); ?></div>
                                            <div class="nm"><?php echo htmlspecialchars($fullName); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-c">
                                        <div class="plaque-thumb" onclick="openLightbox(this)" 
                                            data-front="<?php echo htmlspecialchars($frontImg); ?>" 
                                            data-back="<?php echo htmlspecialchars($backImg); ?>" 
                                            data-year="<?php echo htmlspecialchars($king->king_year); ?>" 
                                            data-name="<?php echo htmlspecialchars($fullName); ?>">
                                            <img src="<?php echo htmlspecialchars($frontImg); ?>" alt="<?php echo htmlspecialchars($king->king_year); ?>">
                                        </div>
                                    </div>
                                    <div class="col-r">
                                        <?php if (!$isLeft) : ?>
                                            <div class="yr"><?php echo htmlspecialchars($king->king_year); ?></div>
                                            <div class="nm"><?php echo htmlspecialchars($fullName); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php 
                            $index++;
                            endforeach; 
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>

<!-- ═══ LIGHTBOX ELEMENTS ═══ -->
<div class="lightbox-bg" id="lbBg" onclick="closeLightbox()"></div>
<button class="lightbox-close" id="lbClose" onclick="closeLightbox()">✕</button>

<div class="fly-card" id="flyCard" onclick="event.stopPropagation(); this.classList.toggle('flipped')">
    <div class="fly-card-inner">
        <div class="fly-card-front"><img id="fcFront" src="" alt="Vorderseite"></div>
        <div class="fly-card-back"><img id="fcBack" src="" alt="Rückseite"></div>
    </div>
</div>

<div class="lightbox-info" id="lbInfo">
    <div class="lb-yr" id="lbYear"></div>
    <div class="lb-nm" id="lbName"></div>
    <div class="lightbox-hint">▶ Klick auf die Plakette zum Drehen</div>
</div>

<script>
const flyCard = document.getElementById('flyCard');
const lbBg    = document.getElementById('lbBg');
const lbInfo  = document.getElementById('lbInfo');

const TARGET_W = 320;
const TARGET_H = 415;

let sourceEl = null;   
let isClosing = false; 

function openLightbox(el) {
    if (isClosing) return;
    sourceEl = el;

    const rect = el.getBoundingClientRect();

    document.getElementById('fcFront').src = el.dataset.front;
    document.getElementById('fcBack').src  = el.dataset.back;
    document.getElementById('lbYear').textContent = el.dataset.year;
    document.getElementById('lbName').textContent = el.dataset.name;

    flyCard.classList.remove('flipped');

    flyCard.style.transition = 'none';
    flyCard.style.top    = rect.top + 'px';
    flyCard.style.left   = rect.left + 'px';
    flyCard.style.width  = rect.width + 'px';
    flyCard.style.height = rect.height + 'px';
    flyCard.classList.add('visible');

    flyCard.offsetHeight;

    flyCard.style.transition = '';
    const targetTop  = (window.innerHeight - TARGET_H) / 2 - 40;
    const targetLeft = (window.innerWidth - TARGET_W) / 2;
    flyCard.style.top    = targetTop + 'px';
    flyCard.style.left   = targetLeft + 'px';
    flyCard.style.width  = TARGET_W + 'px';
    flyCard.style.height = TARGET_H + 'px';

    lbBg.classList.add('active');
}

function closeLightbox() {
    if (isClosing || !sourceEl) return;
    isClosing = true;

    const wasFlipped = flyCard.classList.contains('flipped');

    if (wasFlipped) {
        flyCard.classList.remove('flipped');
        setTimeout(() => flyBack(), 850);
    } else {
        flyBack();
    }
}

function flyBack() {
    lbBg.classList.remove('active');
    const rect = sourceEl.getBoundingClientRect();

    flyCard.style.top    = rect.top + 'px';
    flyCard.style.left   = rect.left + 'px';
    flyCard.style.width  = rect.width + 'px';
    flyCard.style.height = rect.height + 'px';

    flyCard.addEventListener('transitionend', function handler(e) {
        if (e.propertyName !== 'top') return; 
        flyCard.removeEventListener('transitionend', handler);
        flyCard.classList.remove('visible');
        sourceEl = null;
        isClosing = false;
    });
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>
