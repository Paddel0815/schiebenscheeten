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

?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wartungsmodus - Schiebenscheeten</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo Uri::root(); ?>templates/<?php echo $this->template; ?>/css/template.css">
    <style>
        .offline-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--h-blue);
            color: var(--h-white);
            text-align: center;
            padding: 20px;
            background-image: url('https://www.transparenttextures.com/patterns/cubes.png');
        }
        .offline-card {
            background: rgba(255,255,255,0.1);
            padding: 50px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            max-width: 600px;
        }
        .offline-card h1 {
            color: var(--h-gold);
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .offline-card p {
            font-size: 1.1rem;
            margin-bottom: 30px;
        }
        .login-form input {
            padding: 10px;
            border: 1px solid var(--h-silver);
            border-radius: 4px;
            margin-bottom: 10px;
            width: 100%;
            max-width: 300px;
        }
    </style>
</head>
<body>
    <div class="offline-page">
        <div class="offline-card">
            <h1>Dat ole schall bliewen</h1>
            <p>Die Website der Harpstedter Bürgerschützen wird aktuell überarbeitet und ist in Kürze wieder erreichbar.</p>
            
            <form action="<?php echo Uri::root(); ?>" method="post" class="login-form">
                <input type="text" name="username" placeholder="Benutzername" />
                <br>
                <input type="password" name="password" placeholder="Passwort" />
                <br>
                <button type="submit" class="btn btn-primary" name="Submit">Webmaster Login</button>
                <input type="hidden" name="option" value="com_users" />
                <input type="hidden" name="task" value="user.login" />
                <?php echo HTMLHelper::_('form.token'); ?>
            </form>
        </div>
    </div>
</body>
</html>
