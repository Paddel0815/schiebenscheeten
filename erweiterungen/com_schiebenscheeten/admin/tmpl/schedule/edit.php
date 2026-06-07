<?php
use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;

HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('behavior.keepalive');
?>

<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&layout=edit&id=' . (int) $this->item->id); ?>" method="post" name="adminForm" id="schedule-form" class="form-validate">

	<div class="row">
		<div class="col-md-9">
			<div class="card mb-3">
				<div class="card-body">
					<?php echo $this->form->renderField('title'); ?>
					<div class="row">
						<div class="col-md-6">
							<?php echo $this->form->renderField('schedule_type'); ?>
						</div>
						<div class="col-md-6">
							<?php echo $this->form->renderField('day_title'); ?>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4">
							<?php echo $this->form->renderField('start_time'); ?>
						</div>
						<div class="col-md-4">
							<?php echo $this->form->renderField('end_time'); ?>
						</div>
						<div class="col-md-4">
							<?php echo $this->form->renderField('location'); ?>
						</div>
					</div>
					<?php echo $this->form->renderField('description'); ?>
				</div>
			</div>
		</div>
		<div class="col-md-3">
			<div class="card mb-3">
				<div class="card-header">
					<strong>Zuordnung</strong>
				</div>
				<div class="card-body">
					<?php echo $this->form->renderField('event_year'); ?>
					<?php echo $this->form->renderField('id'); ?>
				</div>
			</div>
		</div>
	</div>

	<input type="hidden" name="task" value="" />
	<?php echo HTMLHelper::_('form.token'); ?>
</form>
