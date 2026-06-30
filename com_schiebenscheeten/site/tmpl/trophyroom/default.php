<?php
\defined('_JEXEC') or die;

use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$placeholderImg = Uri::root() . 'media/com_schiebenscheeten/images/placeholder_trophy.png';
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

    .trophy-wrap {
        font-family: var(--font-body);
        background-color: var(--h-bg);
        color: var(--h-text);
        padding-bottom: 50px;
    }

    .trophy-header {
        text-align: center;
        padding: 4rem 2rem 2rem;
    }

    .trophy-header h1 {
        font-family: var(--font-heading);
        font-size: 3.5rem;
        margin: 0;
        color: var(--h-blue);
        font-style: italic;
        font-weight: 700;
    }

    .trophy-header p {
        color: var(--h-text-light);
        font-size: 1.1rem;
        max-width: 600px;
        margin: 1rem auto;
    }

    /* The Trophy Room Grid */
    .trophy-room {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 2rem;
        padding: 2rem;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Display Case Card (Light Theme) */
    .display-case {
        position: relative;
        width: 260px;
        height: 400px;
        background: var(--h-white);
        border: 1px solid var(--h-silver);
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 10px 30px rgba(10, 35, 66, 0.05);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        padding-bottom: 2rem;
        text-decoration: none;
    }

    .display-case::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; height: 10px;
        background: linear-gradient(to right, var(--h-gold), var(--h-gold-light));
        pointer-events: none;
        z-index: 1;
    }

    .display-case:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(10, 35, 66, 0.15);
        border-color: var(--h-gold-light);
    }

    /* Glass Reflection Effect */
    .display-case::after {
        content: '';
        position: absolute;
        top: 0; left: -100%; width: 50%; height: 100%;
        background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.4) 50%, rgba(255,255,255,0) 100%);
        transform: skewX(-25deg);
        transition: left 0.7s ease;
        pointer-events: none;
    }
    .display-case:hover::after {
        left: 200%;
    }

    /* The Trophy Image */
    .trophy-img {
        width: 140px;
        height: auto;
        max-height: 220px;
        object-fit: contain;
        margin-bottom: auto;
        margin-top: 40px;
        filter: drop-shadow(0 15px 15px rgba(0,0,0,0.1));
        transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        z-index: 2;
    }

    .display-case:hover .trophy-img {
        transform: scale(1.1) translateY(-5px);
    }

    /* Pedestal Base */
    .pedestal {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 60px;
        background: linear-gradient(to bottom, #ECEFF1, #CFD8DC);
        border-top: 1px solid #B0BEC5;
        z-index: 1;
    }
    
    .pedestal::before {
        content: '';
        position: absolute;
        top: 0; left: 10%; right: 10%;
        height: 10px;
        background: rgba(0,0,0,0.05);
        border-radius: 50%;
        filter: blur(5px);
    }

    /* Trophy Info */
    .trophy-info {
        text-align: center;
        z-index: 2;
        padding: 0 20px;
        margin-bottom: 20px;
    }

    .trophy-title {
        font-family: var(--font-heading);
        font-size: 1.3rem;
        color: var(--h-blue);
        margin: 0 0 5px 0;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .trophy-desc {
        font-size: 0.9rem;
        color: var(--h-text-light);
        margin: 0;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.3s ease;
    }

    .display-case:hover .trophy-desc {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<div class="trophy-wrap">
    <div class="trophy-header">
        <h1>Das Pokalzimmer</h1>
        <p>Treten Sie ein und betrachten Sie die historischen Wanderpokale und Trophäen der Harpstedter Bürgerschützen.</p>
    </div>

    <div class="trophy-room">
        <?php foreach ($this->items as $item) : 
            $img = !empty($item->image_url) ? $item->image_url : $placeholderImg;
            $link = Route::_('index.php?option=com_schiebenscheeten&view=trophytimeline&code=' . $item->code);
        ?>
            <a href="<?php echo $link; ?>" class="display-case">
                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($item->title); ?>" class="trophy-img">
                <div class="trophy-info">
                    <h3 class="trophy-title"><?php echo htmlspecialchars($item->title); ?></h3>
                    <p class="trophy-desc"><?php echo htmlspecialchars($item->short_title); ?></p>
                </div>
                <div class="pedestal"></div>
            </a>
        <?php endforeach; ?>
    </div>
</div>
