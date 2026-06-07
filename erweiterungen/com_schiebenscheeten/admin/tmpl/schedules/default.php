<?php
use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Factory;

HTMLHelper::_('behavior.multiselect');
HTMLHelper::_('formbehavior.chosen', 'select');
HTMLHelper::_('draggablelist.draggable');

$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));
$saveOrder = $listOrder == 'a.ordering';
if ($saveOrder)
{
	$saveOrderingUrl = 'index.php?option=com_schiebenscheeten&task=schedules.saveOrderAjax&tmpl=component';
	HTMLHelper::_('sortablelist.sortable', 'scheduleList', 'adminForm', strtolower($listDirn), $saveOrderingUrl, false, true);
}
?>

<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=schedules'); ?>" method="post" name="adminForm" id="adminForm">

	<!-- Custom Filter Menu for Year and Type -->
	<div class="card mb-3">
		<div class="card-body">
			<div class="row">
				<div class="col-md-6">
					<label class="form-label" for="filter_event_year">Fest-Jahr</label>
					<select name="filter_event_year" id="filter_event_year" class="form-select form-select-sm" onchange="this.form.submit()">
						<?php foreach ($this->activeFilterMenu['years'] as $y) : ?>
							<option value="<?php echo (int) $y; ?>" <?php echo $this->activeFilterMenu['currentYear'] == $y ? 'selected="selected"' : ''; ?>>
								<?php echo (int) $y; ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="filter_schedule_type">Tag / Typ</label>
					<select name="filter_schedule_type" id="filter_schedule_type" class="form-select form-select-sm" onchange="this.form.submit()">
						<?php foreach ($this->activeFilterMenu['types'] as $val => $label) : ?>
							<option value="<?php echo $this->escape($val); ?>" <?php echo $this->activeFilterMenu['currentType'] == $val ? 'selected="selected"' : ''; ?>>
								<?php echo $this->escape($label); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>
		</div>
	</div>

	<?php if (empty($this->items)) : ?>
		<div class="alert alert-info">
			Keine Programmpunkte gefunden. 
			<br><br>
			<strong>Tipp:</strong> Klicke oben auf <strong>"Aus Vorjahr kopieren"</strong>, um den Ablauf aus dem vorherigen Jahr automatisch zu übernehmen!
		</div>
	<?php else : ?>
		<table class="table table-striped table-hover" id="scheduleList">
			<thead>
				<tr>
					<th width="1%" class="text-center d-none d-md-table-cell">
						<?php echo HTMLHelper::_('searchtools.sort', '', 'a.ordering', $listDirn, $listOrder, null, 'asc', 'JGRID_HEADING_ORDERING', 'icon-menu-2'); ?>
					</th>
					<th width="1%" class="text-center">
						<?php echo HTMLHelper::_('grid.checkall'); ?>
					</th>
					<th width="10%">
						<?php echo HTMLHelper::_('searchtools.sort', 'Uhrzeit', 'a.start_time', $listDirn, $listOrder); ?>
					</th>
					<th>
						<?php echo HTMLHelper::_('searchtools.sort', 'Titel', 'a.title', $listDirn, $listOrder); ?>
					</th>
					<th width="15%">
						<?php echo HTMLHelper::_('searchtools.sort', 'Ort', 'a.location', $listDirn, $listOrder); ?>
					</th>
					<th width="1%" class="text-nowrap">
						<?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?>
					</th>
				</tr>
			</thead>
			<tbody<?php if ($saveOrder) : ?> class="js-draggable" data-url="<?php echo $saveOrderingUrl; ?>" data-direction="<?php echo strtolower($listDirn); ?>" data-nested="false"<?php endif; ?>>
				<?php foreach ($this->items as $i => $item) : 
					$ordering = ($listOrder == 'a.ordering');
				?>
					<tr class="row<?php echo $i % 2; ?>" data-draggable-group="1">
						<td class="text-center d-none d-md-table-cell">
							<?php
							$iconClass = '';
							if (!$saveOrder)
							{
								$iconClass = ' inactive tip-top hasTooltip" title="' . HTMLHelper::_('tooltipText', 'JORDERINGDISABLED');
							}
							?>
							<span class="sortable-handler <?php echo $iconClass; ?>">
								<span class="icon-menu" aria-hidden="true"></span>
							</span>
							<?php if ($saveOrder) : ?>
								<input type="text" style="display:none" name="order[]" size="5" value="<?php echo $item->ordering; ?>" class="width-20 text-area-order" />
							<?php endif; ?>
						</td>
						<td class="text-center">
							<?php echo HTMLHelper::_('grid.id', $i, $item->id); ?>
						</td>
						<td>
							<?php 
							echo substr($item->start_time, 0, 5) . ' Uhr'; 
							if (!empty($item->end_time) && $item->end_time !== '00:00:00') {
								echo ' - ' . substr($item->end_time, 0, 5) . ' Uhr';
							}
							?>
						</td>
						<td>
							<a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=schedule.edit&id=' . $item->id); ?>">
								<?php echo $this->escape($item->title); ?>
							</a>
							<?php if (!empty($item->description)) : ?>
								<div class="small schiebenscheeten-muted">
									<?php echo strip_tags($item->description); ?>
								</div>
							<?php endif; ?>
						</td>
						<td>
							<?php echo $this->escape($item->location); ?>
						</td>
						<td>
							<?php echo $item->id; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<?php echo $this->pagination->getListFooter(); ?>
	<?php endif; ?>

	<input type="hidden" name="task" value="" />
	<input type="hidden" name="boxchecked" value="0" />
	<?php echo HTMLHelper::_('form.token'); ?>
</form>
