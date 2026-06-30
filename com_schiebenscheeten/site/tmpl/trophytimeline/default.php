<?php
\defined('_JEXEC') or die;

use Joomla\CMS\Router\Route;
?>

<style>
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
        
        --rott-1: #c0392b; /* I. Rott - Rot */
        --rott-2: #d35400; /* II. Rott - Orange */
        --rott-3: #2980b9; /* III. Rott - Blau */
        --rott-4: #27ae60; /* IV. Rott - Grün */
    }

    .timeline-wrap {
        font-family: var(--font-body);
        background-color: var(--h-bg);
        color: var(--h-text);
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
        padding-bottom: 50px;
    }

    /* Header */
    .tl-header {
        background-color: var(--h-white);
        padding: 40px 20px;
        text-align: center;
        border-bottom: 3px solid var(--h-gold);
        position: relative;
        z-index: 10;
        box-shadow: 0 4px 20px rgba(10,35,66,0.05);
    }

    .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: var(--h-gold);
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: color 0.3s;
        text-decoration: none;
    }
    .back-link:hover { color: var(--h-blue); }

    .tl-header h1 {
        color: var(--h-blue);
        font-size: 3rem;
        margin-bottom: 15px;
        font-weight: 700;
        font-style: italic;
        font-family: var(--font-heading);
    }

    .tl-header p {
        font-size: 1.1rem;
        color: var(--h-text-light);
        max-width: 600px;
        margin: 0 auto;
    }

    /* Timeline Container */
    .timeline-container {
        position: relative;
        max-width: 1000px;
        margin: 60px auto;
        padding: 20px;
    }

    .timeline-container::after {
        content: '';
        position: absolute;
        width: 4px;
        background-color: var(--h-gold);
        top: 0;
        bottom: 0;
        left: 50%;
        margin-left: -2px;
        border-radius: 2px;
    }

    /* Timeline Item */
    .timeline-item {
        padding: 10px 40px;
        position: relative;
        background-color: inherit;
        width: 50%;
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s ease, transform 0.8s ease;
    }

    .timeline-item.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .timeline-item.left { left: 0; text-align: right; }
    .timeline-item.right { left: 50%; text-align: left; }

    /* The circles on the timeline */
    .timeline-item::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        right: -10px;
        background-color: var(--h-white);
        border: 4px solid var(--h-gold);
        top: 45px;
        border-radius: 50%;
        z-index: 1;
    }
    .timeline-item.right::after { left: -10px; }

    /* Content Box */
    .content {
        padding: 30px;
        background-color: var(--h-white);
        position: relative;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(10,35,66,0.05);
        transition: transform 0.3s, box-shadow 0.3s;
        z-index: 2;
    }

    .timeline-item.right .content { border-left: 4px solid var(--h-gold); }
    .timeline-item.left .content { border-right: 4px solid var(--h-gold); }

    .timeline-item.right .rott-1 { border-left-color: var(--rott-1); }
    .timeline-item.right .rott-2 { border-left-color: var(--rott-2); }
    .timeline-item.right .rott-3 { border-left-color: var(--rott-3); }
    .timeline-item.right .rott-4 { border-left-color: var(--rott-4); }

    .timeline-item.left .rott-1 { border-right-color: var(--rott-1); }
    .timeline-item.left .rott-2 { border-right-color: var(--rott-2); }
    .timeline-item.left .rott-3 { border-right-color: var(--rott-3); }
    .timeline-item.left .rott-4 { border-right-color: var(--rott-4); }

    .timeline-item:hover .content {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(10,35,66,0.1);
    }

    .year-badge {
        position: absolute;
        top: -15px;
        background-color: var(--h-blue);
        color: var(--h-gold);
        padding: 6px 15px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 1.1rem;
        font-family: var(--font-body);
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .timeline-item.left .year-badge { right: 30px; }
    .timeline-item.right .year-badge { left: 30px; }

    .king-name {
        font-size: 1.8rem;
        margin-top: 10px;
        font-family: var(--font-heading);
        color: var(--h-blue);
    }

    .king-title {
        color: var(--h-text-light);
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
    }

    .rott-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
        margin-top: 10px;
    }
    .timeline-item.left .rott-badge { margin-left: auto; }
    
    .badge-r1 { background: rgba(192, 57, 43, 0.1); color: var(--rott-1); }
    .badge-r2 { background: rgba(211, 84, 0, 0.1); color: var(--rott-2); }
    .badge-r3 { background: rgba(41, 128, 185, 0.1); color: var(--rott-3); }
    .badge-r4 { background: rgba(39, 174, 96, 0.1); color: var(--rott-4); }

    .team-list {
        margin-top: 10px;
        font-size: 0.95rem;
        color: var(--h-text);
    }

    /* Connectors */
    .connector {
        position: absolute;
        top: 55px;
        width: 40px;
        height: 2px;
        background-color: var(--h-silver);
        z-index: 1;
    }
    .timeline-item.left .connector { right: 0; }
    .timeline-item.right .connector { left: 0; }

    @media screen and (max-width: 900px) {
        .timeline-container::after { left: 31px; }
        .timeline-item { width: 100%; padding-left: 70px; padding-right: 25px; }
        .timeline-item.left, .timeline-item.right { left: 0; text-align: left; }
        .timeline-item.left .content { border-right-width: 1px; border-right-color: var(--h-silver); border-left: 4px solid var(--h-gold); }
        .timeline-item.left .rott-1 { border-left-color: var(--rott-1); }
        .timeline-item.left .rott-2 { border-left-color: var(--rott-2); }
        .timeline-item.left .rott-3 { border-left-color: var(--rott-3); }
        .timeline-item.left .rott-4 { border-left-color: var(--rott-4); }
        .timeline-item.left::after, .timeline-item.right::after { left: 21px; }
        .timeline-item.left .year-badge, .timeline-item.right .year-badge { left: 30px; right: auto; }
        .timeline-item.left .connector, .timeline-item.right .connector { left: 31px; width: 40px; }
        .timeline-item.left .rott-badge { margin-left: 0; }
    }
</style>

<div class="timeline-wrap">
    <div class="tl-header">
        <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=trophyroom'); ?>" class="back-link"><i class="fa-solid fa-arrow-left"></i> Zurück zum Pokalzimmer</a>
        <h1><?php echo htmlspecialchars($this->competition->title); ?> Historie</h1>
        <p><?php echo nl2br(htmlspecialchars($this->competition->description)); ?></p>
    </div>

    <div class="timeline-container">
        <?php 
        $index = 0;
        foreach ($this->items as $item) : 
            $isLeft = ($index % 2 === 0);
            $sideClass = $isLeft ? 'left' : 'right';
            $rottClass = 'rott-' . (int)$item->rott_id;
            $badgeClass = 'badge-r' . (int)$item->rott_id;

            $rottNames = [
                1 => 'I. Rott',
                2 => 'II. Rott',
                3 => 'III. Rott',
                4 => 'IV. Rott'
            ];
            $rottName = isset($rottNames[$item->rott_id]) ? $rottNames[$item->rott_id] : $item->rott_id . '. Rott';
        ?>
            <div class="timeline-item <?php echo $sideClass; ?>">
                <div class="connector"></div>
                <div class="content <?php echo $rottClass; ?>">
                    <div class="year-badge"><?php echo htmlspecialchars($item->event_year); ?></div>
                    <div class="king-title">Pokalsieger</div>
                    <h2 class="king-name">
                        <?php 
                        if ($item->firstname || $item->lastname) {
                            echo htmlspecialchars(trim($item->firstname . ' ' . $item->lastname));
                        } else {
                            // Wenn kein Name da ist, ist es vermutlich ein Team-Sieg des Rotts.
                            echo htmlspecialchars($rottName . ' (Team)');
                        }
                        ?>
                    </h2>
                    
                    <?php if ($item->rott_id) : ?>
                    <div class="rott-badge <?php echo $badgeClass; ?>">
                        <i class="fa-solid fa-bullseye"></i> <?php echo htmlspecialchars($rottName); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php 
        $index++;
        endforeach; 
        
        if (empty($this->items)) :
        ?>
            <div style="text-align: center; padding: 50px;">Bisher keine Einträge in der Datenbank für diesen Pokal.</div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Intersection Observer for Scroll Animations
    const timelineItems = document.querySelectorAll('.timeline-item');
    
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.2
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    timelineItems.forEach(item => {
        observer.observe(item);
    });
</script>
