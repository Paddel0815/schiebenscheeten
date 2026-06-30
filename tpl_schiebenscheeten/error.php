<?php
/**
 * @package     Joomla.Site
 * @subpackage  tpl_schiebenscheeten
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

$app = Factory::getApplication();
$doc = $app->getDocument();

// Fehlercode und Nachricht holen
$errorCode = $this->error->getCode();
$errorMsg  = $this->error->getMessage();

?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $errorCode; ?> - <?php echo htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo Uri::root(); ?>templates/<?php echo $this->template; ?>/css/template.css">
    <style>
        .error-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--h-bg);
            text-align: center;
            padding: 20px;
        }
        .error-card {
            background: var(--h-white);
            padding: 50px;
            border-radius: 8px;
            box-shadow: 0 15px 40px rgba(10,35,66,0.1);
            border-top: 4px solid var(--h-gold);
            max-width: 600px;
        }
        .error-code {
            font-size: 6rem;
            color: var(--h-blue);
            font-family: var(--font-heading);
            line-height: 1;
            margin-bottom: 10px;
        }
        .error-message {
            font-size: 1.5rem;
            color: var(--h-text-light);
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="error-page">
        <div class="error-card">
            <div class="error-code"><?php echo $errorCode; ?></div>
            <div class="error-message"><?php echo htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8'); ?></div>
            <p>Die gesuchte Seite konnte nicht gefunden werden oder ein anderer Fehler ist aufgetreten.</p>
            <br>
            <a href="<?php echo Uri::root(); ?>" class="btn btn-primary">Zurück zur Startseite</a>
        </div>
    </div>
</body>
</html>
