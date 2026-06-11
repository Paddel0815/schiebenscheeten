<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('behavior.keepalive');

?>
<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&layout=edit&id=' . (int) $this->item->id); ?>" method="post" name="adminForm" id="adminForm" class="form-validate">
	<div class="row">
		<div class="col-md-6">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title">Personendaten & Amt</h5>
					<?php echo $this->form->renderField('status_code'); ?>
					<?php echo $this->form->renderField('firstname'); ?>
					<?php echo $this->form->renderField('lastname'); ?>
					<?php echo $this->form->renderField('rott_id'); ?>
				</div>
			</div>
		</div>
		<div class="col-md-6">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title">Historie (Zeiträume & Dienstgrade)</h5>
					<?php echo $this->form->renderField('history'); ?>
				</div>
			</div>
		</div>
	</div>

	<input type="hidden" name="task" value="">
	<?php echo $this->form->renderField('id'); ?>
	<?php echo HTMLHelper::_('form.token'); ?>
</form>
