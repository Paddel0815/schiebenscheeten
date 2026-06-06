<?php
/**
 * Layout for Countdown Form
 */
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;

/** @var \Joomla\CMS\Form\Form $form */
$form = $this->form;
?>

<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=countdown'); ?>" method="post" name="adminForm" id="adminForm">
    
    <?php if ($form) : ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <fieldset class="form-horizontal">
                            <?php echo $form->renderFieldset('countdown'); ?>
                        </fieldset>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="alert alert-info">
                    <h4>Info</h4>
                    <p>Speichere hier die zentralen Texte und Daten für den Countdown. Diese Werte werden im Frontend-Modul `mod_ss_countdown` live geladen.</p>
                </div>
            </div>
        </div>
    <?php else : ?>
        <div class="alert alert-danger">Fehler beim Laden des Formulars.</div>
    <?php endif; ?>

    <input type="hidden" name="task" value="" />
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
