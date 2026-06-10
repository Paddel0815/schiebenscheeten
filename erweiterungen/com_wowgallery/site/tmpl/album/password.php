<?php
\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

HTMLHelper::_('behavior.core');
HTMLHelper::_('formbehavior.chosen', 'select');

$app = \Joomla\CMS\Factory::getApplication();
$itemid = $app->getInput()->getInt('Itemid', 0);
?>
<div class="wowgallery-album-password">
    <h2><?php echo htmlspecialchars($this->item->title, ENT_QUOTES, 'UTF-8'); ?></h2>
    <?php if (!empty($this->item->sub_title)): ?>
        <p class="lead"><?php echo htmlspecialchars($this->item->sub_title, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <div class="card mt-4 mb-4">
        <div class="card-body">
            <h5 class="card-title"><?php echo Text::_('COM_WOWGALLERY_PASSWORD_REQUIRED'); ?></h5>
            <p class="card-text"><?php echo Text::_('COM_WOWGALLERY_PASSWORD_DESC'); ?></p>

            <form action="<?php echo Route::_('index.php?option=com_wowgallery&task=album.checkPassword'); ?>" method="post" class="form-validate form-inline">
                <div class="input-group mb-3">
                    <input type="password" name="album_password" class="form-control" placeholder="<?php echo Text::_('COM_WOWGALLERY_ENTER_PASSWORD'); ?>" required>
                    <button class="btn btn-primary" type="submit"><?php echo Text::_('COM_WOWGALLERY_SUBMIT'); ?></button>
                </div>
                <input type="hidden" name="id" value="<?php echo (int) $this->item->id; ?>">
                <input type="hidden" name="Itemid" value="<?php echo $itemid; ?>">
                <?php echo HTMLHelper::_('form.token'); ?>
            </form>
        </div>
    </div>
</div>
