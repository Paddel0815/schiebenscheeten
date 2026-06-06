<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;

$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));

?>
<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=addresses'); ?>" method="post" name="adminForm" id="adminForm">
	<div class="row mb-3">
		<div class="col-md-6">
			<div class="input-group">
				<input type="text" name="filter_search" class="form-control" value="<?php echo $this->escape($this->state->get('filter.search')); ?>" placeholder="Straße oder Hausnummer suchen...">
				<button type="submit" class="btn btn-primary"><span class="fa fa-search"></span> Suchen</button>
				<button type="button" class="btn btn-secondary" onclick="document.adminForm.filter_search.value='';document.adminForm.filter_rott_id.value='';this.form.submit();"><span class="fa fa-times"></span> Leeren</button>
			</div>
		</div>
		<div class="col-md-6">
			<select name="filter_rott_id" class="form-select" onchange="this.form.submit()">
				<option value="">- Alle Rotts -</option>
				<option value="0" <?php echo $this->state->get('filter.rott_id') === '0' ? 'selected' : ''; ?>>Unzugewiesen</option>
				<?php foreach ($this->rotts as $rott): ?>
					<option value="<?php echo (int)$rott->id; ?>" <?php echo $this->state->get('filter.rott_id') == $rott->id ? 'selected' : ''; ?>>
						<?php echo $this->escape($rott->title); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>

	<table class="table table-striped table-hover">
		<thead>
			<tr>
				<th><?php echo HTMLHelper::_('searchtools.sort', 'Straße', 'a.street', $listDirn, $listOrder); ?></th>
				<th>Hausnummer</th>
				<th>Rott</th>
				<th>Zuweisung</th>
			</tr>
		</thead>
		<tbody>
			<?php if (empty($this->items)) : ?>
				<tr><td colspan="4">Keine Adressen gefunden.</td></tr>
			<?php else : ?>
				<?php foreach ($this->items as $i => $item) : ?>
					<tr>
						<td><?php echo $this->escape($item->street); ?></td>
						<td><?php echo $this->escape($item->housenumber); ?></td>
						<td>
							<?php if ($item->rott_title) : ?>
								<span class="badge bg-primary"><?php echo $this->escape($item->rott_title); ?></span>
							<?php else : ?>
								<span class="badge bg-secondary">Unzugewiesen</span>
							<?php endif; ?>
						</td>
						<td>
							<?php if ($item->manual_override) : ?>
								Manuell (Überschreibt Karte)
							<?php elseif ($item->polygon_id) : ?>
								Über Karte (Polygon #<?php echo (int)$item->polygon_id; ?>)
							<?php else : ?>
								-
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>

	<?php echo $this->pagination->getListFooter(); ?>

	<input type="hidden" name="task" value="">
	<input type="hidden" name="boxchecked" value="0">
	<input type="hidden" name="filter_order" value="<?php echo $listOrder; ?>">
	<input type="hidden" name="filter_order_Dir" value="<?php echo $listDirn; ?>">
	<?php echo HTMLHelper::_('form.token'); ?>
</form>
