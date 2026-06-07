<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;

$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));

?>
<ul class="nav nav-tabs mb-3">
	<li class="nav-item">
		<a class="nav-link <?php echo $this->activeTab === 'O' ? 'active' : ''; ?>" href="#" onclick="document.adminForm.filter_status_code.value='O';document.adminForm.submit();">Offiziere</a>
	</li>
	<li class="nav-item">
		<a class="nav-link <?php echo $this->activeTab === 'K' ? 'active' : ''; ?>" href="#" onclick="document.adminForm.filter_status_code.value='K';document.adminForm.submit();">Korporale</a>
	</li>
</ul>

<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=historicofficers'); ?>" method="post" name="adminForm" id="adminForm">
	<div class="row mb-3">
		<div class="col-md-6">
			<div class="input-group">
				<input type="text" name="filter_search" class="form-control" value="<?php echo $this->escape($this->state->get('filter.search')); ?>" placeholder="Name suchen...">
				<button type="submit" class="btn btn-primary"><span class="fa fa-search"></span> Suchen</button>
				<button type="button" class="btn btn-secondary" onclick="document.adminForm.filter_search.value='';this.form.submit();"><span class="fa fa-times"></span> Leeren</button>
			</div>
		</div>
	</div>

	<table class="table table-striped table-hover">
		<thead>
			<tr>
				<th style="width: 1%;">
					<?php echo HTMLHelper::_('grid.checkall'); ?>
				</th>
				<th><?php echo HTMLHelper::_('searchtools.sort', 'Nachname', 'a.lastname', $listDirn, $listOrder); ?></th>
				<th>Vorname</th>
				<th>Rott</th>
				<th>Historie (Zeiträume)</th>
			</tr>
		</thead>
		<tbody>
			<?php if (empty($this->items)) : ?>
				<tr><td colspan="5">Keine Einträge gefunden.</td></tr>
			<?php else : ?>
				<?php foreach ($this->items as $i => $item) : ?>
					<tr>
						<td><?php echo HTMLHelper::_('grid.id', $i, $item->id); ?></td>
						<td>
							<a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=historicofficer.edit&id=' . $item->id); ?>">
								<?php echo $this->escape($item->lastname); ?>
							</a>
						</td>
						<td><?php echo $this->escape($item->firstname); ?></td>
						<td><?php echo $this->escape($item->rott_title); ?></td>
						<td>
							<?php 
								if (!empty($item->history_json)) {
									$hist = json_decode($item->history_json, true);
									if (is_array($hist)) {
										foreach ($hist as $h) {
											$years = $h['start_year'];
											if (!empty($h['end_year'])) {
												$years .= ' - ' . $h['end_year'];
											}
											$rank = !empty($h['rank']) ? ' (' . $h['rank'] . ')' : '';
											echo '<div><span class="badge bg-info">' . $years . '</span>' . $this->escape($rank) . '</div>';
										}
									}
								}
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>

	<?php echo $this->pagination->getListFooter(); ?>

	<input type="hidden" name="task" value="">
	<input type="hidden" name="boxchecked" value="0">
	<input type="hidden" name="filter_status_code" value="<?php echo $this->activeTab; ?>">
	<input type="hidden" name="filter_order" value="<?php echo $listOrder; ?>">
	<input type="hidden" name="filter_order_Dir" value="<?php echo $listDirn; ?>">
	<?php echo HTMLHelper::_('form.token'); ?>
</form>
