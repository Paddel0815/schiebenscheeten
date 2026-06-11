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
                    <h3 class="card-title">Kinderkönig Daten</h3>
                    <hr>
                    <?php echo $this->form->renderField('king_year'); ?>
                    <?php echo $this->form->renderField('firstname'); ?>
                    <?php echo $this->form->renderField('lastname'); ?>
                    <?php echo $this->form->renderField('rott_id'); ?>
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