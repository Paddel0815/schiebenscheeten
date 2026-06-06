<?php
defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('bootstrap.renderModal');
?>

<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&layout=edit&id=' . (int) $this->item->id); ?>" method="post" name="adminForm" id="item-form" class="form-validate">

    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars($this->item->firstname . ' ' . $this->item->lastname); ?> (König <?php echo $this->item->king_year; ?>)</h3>
                    <p class="text-muted">Lade hier historische Medien hoch oder wähle sie aus. Die Bilder werden automatisch in der interaktiven Ehrentafel auf der Website angezeigt.</p>
                    <hr>
                    <?php echo $this->form->renderField('king_year'); ?>
                    <?php echo $this->form->renderField('firstname'); ?>
                    <?php echo $this->form->renderField('lastname'); ?>
                    <?php echo $this->form->renderField('current_rott_id'); ?>
                    <?php echo $this->form->renderField('king_year_override'); ?>
                    <?php echo $this->form->renderField('portrait_url'); ?>
                    <?php echo $this->form->renderField('plaque_front_url'); ?>
                    <?php echo $this->form->renderField('plaque_back_url'); ?>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="task" value="" />
    <?php echo HTMLHelper::_('form.token'); ?>
</form>