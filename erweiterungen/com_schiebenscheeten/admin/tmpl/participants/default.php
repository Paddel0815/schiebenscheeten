<?php

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$app = Factory::getApplication();
$search = $app->getUserState('com_schiebenscheeten.participants.search', '');
$rott = (int) $app->getUserState('com_schiebenscheeten.participants.rott', 0);
$order = (string) $app->getUserState('com_schiebenscheeten.participants.order', 'name');
$direction = strtoupper((string) $app->getUserState('com_schiebenscheeten.participants.direction', 'ASC'));
$edit = $this->editItem;
$pagination = $this->pagination;
$sortLink = static function (string $column, string $label) use ($search, $rott, $order, $direction): string {
	$isActive = $order === $column;
	$nextDirection = $isActive && $direction === 'ASC' ? 'DESC' : 'ASC';
	$icon = $isActive ? ($direction === 'ASC' ? 'fa-sort-asc' : 'fa-sort-desc') : 'fa-sort';
	$params = [
		'option' => 'com_schiebenscheeten',
		'view' => 'participants',
		'filter_search' => (string) $search,
		'filter_rott' => (int) $rott,
		'filter_order' => $column,
		'filter_order_Dir' => $nextDirection,
		'limitstart' => 0,
	];

	return '<a class="schiebenscheeten-sort-link" href="' . Route::_('index.php?' . http_build_query($params)) . '">'
		. htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
		. ' <span class="fa ' . $icon . '" aria-hidden="true"></span></a>';
};
$pageUrl = static function (int $start) use ($search, $rott, $order, $direction): string {
	return Route::_('index.php?' . http_build_query([
		'option' => 'com_schiebenscheeten',
		'view' => 'participants',
		'filter_search' => (string) $search,
		'filter_rott' => (int) $rott,
		'filter_order' => $order,
		'filter_order_Dir' => $direction,
		'limitstart' => max(0, $start),
	]));
};
$editMarchCount = (int) ($edit->marched_year_count ?? 0);
$editMarchSummary = $edit && $editMarchCount > 0
	? 'seit ' . (int) ($edit->first_marched_year ?: $edit->marched_since_year ?: 0) . ' / letzter ' . (int) ($edit->last_marched_year ?: 0) . ' / ' . $editMarchCount
	: '-';
?>
<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=participants.save'); ?>" method="post" class="schiebenscheeten-card mb-4">
	<h2><?php echo $edit ? 'Person bearbeiten' : 'Person anlegen'; ?></h2>
	<input type="hidden" name="id" value="<?php echo (int) ($edit->id ?? 0); ?>">
	<div class="row">
		<div class="col-md-3">
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_FIRSTNAME'); ?></label>
			<input class="form-control" name="firstname" value="<?php echo htmlspecialchars((string) ($edit->firstname ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
		</div>
		<div class="col-md-3">
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_LASTNAME'); ?></label>
			<input class="form-control" name="lastname" value="<?php echo htmlspecialchars((string) ($edit->lastname ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
		</div>
		<div class="col-md-3">
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_CITY'); ?></label>
			<input class="form-control" name="city" value="<?php echo htmlspecialchars((string) ($edit->city ?? 'Harpstedt'), ENT_QUOTES, 'UTF-8'); ?>" required>
		</div>
		<div class="col-md-3">
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_CURRENT_ROTT'); ?></label>
			<select class="form-select" name="current_rott_id">
				<option value="">-</option>
				<?php foreach ($this->rotts as $option) : ?>
					<option value="<?php echo (int) $option->id; ?>" <?php echo (int) ($edit->current_rott_id ?? 0) === (int) $option->id ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($option->title, ENT_QUOTES, 'UTF-8'); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="col-md-3">
			<label>Ausmarschiert seit</label>
			<input class="form-control" type="number" name="marched_since_year" value="<?php echo htmlspecialchars((string) ($edit->marched_since_year ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
		</div>
		<div class="col-md-3">
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_BIRTH_DATE'); ?></label>
			<input class="form-control" type="date" name="birth_date" value="<?php echo htmlspecialchars((string) ($edit->birth_date ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
		</div>
		<div class="col-md-3">
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_BIRTH_YEAR'); ?></label>
			<input class="form-control" type="number" name="birth_year" value="<?php echo htmlspecialchars((string) ($edit->birth_year ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
		</div>
		<div class="col-md-3">
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_PHONE'); ?></label>
			<input class="form-control" name="phone" value="<?php echo htmlspecialchars((string) ($edit->phone ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
		</div>
		<div class="col-md-3">
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_EMAIL'); ?></label>
			<input class="form-control" type="email" name="email" value="<?php echo htmlspecialchars((string) ($edit->email ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
		</div>
		<div class="col-md-3">
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_KING_YEAR'); ?></label>
			<input class="form-control" type="number" name="king_year" value="<?php echo htmlspecialchars((string) ($edit->king_year ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
		</div>
		<div class="col-md-2">
			<label>40 Jahre</label>
			<input class="form-control" type="number" name="anniversary_40" value="<?php echo htmlspecialchars((string) ($edit->anniversary_40 ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
		</div>
		<div class="col-md-2">
			<label>50 Jahre</label>
			<input class="form-control" type="number" name="anniversary_50" value="<?php echo htmlspecialchars((string) ($edit->anniversary_50 ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
		</div>
		<div class="col-md-2">
			<label>60 Jahre</label>
			<input class="form-control" type="number" name="anniversary_60" value="<?php echo htmlspecialchars((string) ($edit->anniversary_60 ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
		</div>
		<div class="col-md-2">
			<label>70 Jahre</label>
			<input class="form-control" type="number" name="anniversary_70" value="<?php echo htmlspecialchars((string) ($edit->anniversary_70 ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
		</div>
	</div>
	<div class="schiebenscheeten-switches">
		<label><input type="checkbox" name="household_confirmed" value="1" <?php echo !empty($edit->household_confirmed) ? 'checked' : ''; ?>> <?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_HOUSEHOLD'); ?></label>
		<label><input type="checkbox" name="is_former_king" value="1" <?php echo !empty($edit->is_former_king) ? 'checked' : ''; ?>> <?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_FORMER_KING'); ?></label>
		<label><input type="checkbox" name="is_deceased" value="1" <?php echo !empty($edit->is_deceased) ? 'checked' : ''; ?>> <?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_DECEASED'); ?></label>
	</div>
	<?php if ($edit) : ?>
		<div class="mt-4 mb-3">
			<h4 style="font-size: 1.1rem; border-bottom: 1px solid #eee; padding-bottom: 5px;">Werdegang / Offiziers-Historie</h4>
			<?php if (!empty($edit->rank_history)) : ?>
				<table class="table table-sm table-striped">
					<thead>
						<tr>
							<th>Datum</th>
							<th>Festjahr</th>
							<th>Aktion</th>
							<th>Dienstgrad / Rolle</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($edit->rank_history as $log) : ?>
							<?php
							$actionLabels = [
								'ernannt_offizier' => 'Offizier ernannt',
								'ernannt_korporal' => 'Korporal ernannt',
								'verabschiedet' => 'Verabschiedet',
								'befoerdert' => 'Befördert',
								'rolle_zugewiesen' => 'Sonderrolle erhalten',
								'verabschiedet_rolle' => 'Sonderrolle abgegeben'
							];
							$actionStr = $actionLabels[$log->action] ?? $log->action;
							$detailStr = implode(' ', array_filter([$log->rank_title, $log->role_title]));
							?>
							<tr>
								<td><?php echo HTMLHelper::_('date', $log->action_date, 'd.m.Y'); ?></td>
								<td><?php echo (int) $log->event_year; ?></td>
								<td><?php echo htmlspecialchars($actionStr, ENT_QUOTES, 'UTF-8'); ?></td>
								<td><strong><?php echo htmlspecialchars($detailStr, ENT_QUOTES, 'UTF-8'); ?></strong></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php else : ?>
				<p class="schiebenscheeten-muted">Noch keine Beförderungen oder Ernennungen im System hinterlegt.</p>
			<?php endif; ?>
		</div>
		<p class="schiebenscheeten-muted">Ausmärsche: <?php echo htmlspecialchars($editMarchSummary, ENT_QUOTES, 'UTF-8'); ?></p>
	<?php endif; ?>
	<label>Ausmarschjahre</label>
	<textarea class="form-control" name="march_years" rows="3" placeholder="z.B. 1999, 2000, 2005"><?php echo htmlspecialchars((string) ($edit->march_years_edit ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
	<p class="schiebenscheeten-muted">Jahre mit Komma, Leerzeichen oder Zeilenumbruch trennen. Einschreibungsjahre bleiben geschützt.</p>
	<label>Ehrungen</label>
	<textarea class="form-control" name="honors" rows="2"><?php echo htmlspecialchars((string) ($edit->honors ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
	<label>Notizen</label>
	<textarea class="form-control" name="notes" rows="2"><?php echo htmlspecialchars((string) ($edit->notes ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
	<button class="btn btn-primary mt-2" type="submit"><span class="fa fa-save" aria-hidden="true"></span> Speichern</button>
	<?php if ($edit) : ?>
		<a class="btn btn-secondary mt-2" href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=participants'); ?>"><span class="fa fa-user-plus" aria-hidden="true"></span> Neu anlegen</a>
	<?php endif; ?>
	<?php echo HTMLHelper::_('form.token'); ?>
</form>

<form action="<?php echo Route::_('index.php'); ?>" method="get" name="adminForm" id="adminForm">
	<input type="hidden" name="option" value="com_schiebenscheeten">
	<input type="hidden" name="view" value="participants">
	<input type="hidden" name="filter_order" value="<?php echo htmlspecialchars($order, ENT_QUOTES, 'UTF-8'); ?>">
	<input type="hidden" name="filter_order_Dir" value="<?php echo htmlspecialchars($direction, ENT_QUOTES, 'UTF-8'); ?>">
	<input type="hidden" name="limitstart" value="0">
	<div class="schiebenscheeten-inline-form mb-3">
		<input type="text" name="filter_search" value="<?php echo htmlspecialchars((string) $search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_SEARCH'); ?>">
		<select name="filter_rott">
			<option value="0"><?php echo Text::_('COM_SCHIEBENSCHEETEN_FILTER_ROTT'); ?></option>
			<?php foreach ($this->rotts as $option) : ?>
				<option value="<?php echo (int) $option->id; ?>" <?php echo $rott === (int) $option->id ? 'selected' : ''; ?>>
					<?php echo htmlspecialchars($option->title, ENT_QUOTES, 'UTF-8'); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<button type="submit" class="btn btn-primary"><span class="fa fa-filter" aria-hidden="true"></span> Filtern</button>
	</div>
</form>

	<div class="schiebenscheeten-panel-head">
		<span><?php echo (int) count($this->items); ?> von <?php echo (int) $pagination->total; ?> Personen · Seite <?php echo (int) $pagination->page; ?> von <?php echo (int) $pagination->pages; ?></span>
	</div>

	<table class="table table-striped">
		<thead>
			<tr>
				<th><?php echo $sortLink('id', 'ID'); ?></th>
				<th><?php echo $sortLink('name', 'Name'); ?></th>
				<th><?php echo $sortLink('city', 'Wohnort'); ?></th>
				<th><?php echo $sortLink('birth', 'Geburt'); ?></th>
				<th><?php echo $sortLink('rott', 'Aktuelles Rott'); ?></th>
				<th><?php echo $sortLink('last_march', 'Ausmärsche'); ?></th>
				<th><?php echo $sortLink('king', 'König'); ?></th>
				<th><?php echo $sortLink('anniversaries', 'Jubiläen'); ?></th>
				<th><?php echo $sortLink('archive', 'Archiv'); ?></th>
				<th></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($this->items as $item) : ?>
				<?php
				$birth = $item->birth_date ? HTMLHelper::_('date', $item->birth_date, 'd.m.Y') : ($item->birth_year ? (string) (int) $item->birth_year : '-');
				$anniversaries = trim(implode(' ', array_filter([(string) $item->anniversary_40, (string) $item->anniversary_50, (string) $item->anniversary_60, (string) ($item->anniversary_70 ?? '')])));
				$firstMarch = (int) ($item->first_marched_year ?: $item->marched_since_year ?: 0);
				$lastMarch = (int) ($item->last_marched_year ?: 0);
				$marchCount = (int) ($item->marched_year_count ?: 0);
				$marchSummary = $marchCount > 0
					? 'seit ' . $firstMarch . ' / letzter ' . $lastMarch . ' / ' . $marchCount
					: '-';
				?>
				<tr>
					<td><?php echo (int) $item->id; ?></td>
					<td><?php echo htmlspecialchars($item->lastname . ', ' . $item->firstname, ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars($item->city, ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars($birth, ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars((string) $item->rott_title, ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars($marchSummary, ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo $item->is_former_king ? (int) $item->king_year : '-'; ?></td>
					<td><?php echo htmlspecialchars($anniversaries !== '' ? $anniversaries : '-', ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo $item->is_deceased ? 'verstorben' : '-'; ?></td>
					<td>
						<div class="d-flex flex-wrap gap-1">
							<a class="btn btn-sm btn-secondary" href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=participants&edit_id=' . (int) $item->id); ?>"><span class="fa fa-pencil" aria-hidden="true"></span> Bearbeiten</a>
							<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=participants.delete'); ?>" method="post" onsubmit="return confirm('Diese Person wirklich endgültig löschen? Einschreibungen, Schießlisten, Rottpokal, Nachfeier, Ausmarschhistorie und Testkopien werden mit gelöscht.');">
								<input type="hidden" name="id" value="<?php echo (int) $item->id; ?>">
								<button type="submit" class="btn btn-sm btn-danger"><span class="fa fa-trash" aria-hidden="true"></span> Löschen</button>
								<?php echo HTMLHelper::_('form.token'); ?>
							</form>
						</div>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<?php if ($pagination->pages > 1) : ?>
		<nav class="schiebenscheeten-pagination" aria-label="Personen Seiten">
			<a class="btn btn-sm btn-secondary <?php echo $pagination->start <= 0 ? 'disabled' : ''; ?>" href="<?php echo $pageUrl((int) $pagination->start - (int) $pagination->limit); ?>"><span class="fa fa-chevron-left" aria-hidden="true"></span> Zurück</a>
			<?php for ($page = 1; $page <= (int) $pagination->pages; $page++) : ?>
				<?php $start = ($page - 1) * (int) $pagination->limit; ?>
				<a class="btn btn-sm <?php echo $page === (int) $pagination->page ? 'btn-primary' : 'btn-secondary'; ?>" href="<?php echo $pageUrl($start); ?>"><?php echo $page; ?></a>
			<?php endfor; ?>
			<a class="btn btn-sm btn-secondary <?php echo ((int) $pagination->start + (int) $pagination->limit) >= (int) $pagination->total ? 'disabled' : ''; ?>" href="<?php echo $pageUrl((int) $pagination->start + (int) $pagination->limit); ?>">Weiter <span class="fa fa-chevron-right" aria-hidden="true"></span></a>
		</nav>
	<?php endif; ?>
