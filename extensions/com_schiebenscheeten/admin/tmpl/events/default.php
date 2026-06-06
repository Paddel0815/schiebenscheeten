<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$edit = $this->editItem;
$latest = $this->items[0] ?? null;
$active = $this->activeItem;
$baseYear = $latest ? (int) ($latest->calendar_year ?: $latest->event_year) : (int) date('Y');
$calendarYear = $edit ? (int) ($edit->calendar_year ?: $edit->event_year) : ($baseYear + 1);
$operationMode = (string) ($edit->operation_mode ?? 'test');
$modeLabel = static fn(string $mode): string => $mode === 'test' ? 'Testbestand' : 'Echtbetrieb';
$modeIcon = static fn(string $mode): string => $mode === 'test' ? 'fa-flask' : 'fa-flag-checkered';
$formatDate = static fn($date): string => $date ? HTMLHelper::_('date', $date, 'd.m.Y') : '-';
$formatMoney = static fn($value): string => number_format((float) $value, 2, ',', '.') . ' €';
$boolText = static fn($value): string => $value ? 'ja' : 'nein';
$liveModeLabel = static fn(string $mode): string => match ($mode) {
	'instant' => Text::_('COM_SCHIEBENSCHEETEN_LIVE_MODE_INSTANT'),
	'approved' => Text::_('COM_SCHIEBENSCHEETEN_LIVE_MODE_APPROVED'),
	default => Text::_('COM_SCHIEBENSCHEETEN_LIVE_MODE_HIDDEN'),
};
$eventUrl = static fn(array $params = []): string => Route::_('index.php?option=com_schiebenscheeten&view=events' . ($params ? '&' . http_build_query($params) : ''));
$dashboardUrl = Route::_('index.php?option=com_schiebenscheeten&view=dashboard');
$isEditing = (bool) $edit;
$formTitle = $isEditing ? 'Festjahr bearbeiten' : 'Neues Festjahr anlegen';
$selectedLabel = $isEditing ? $modeLabel($operationMode) . ' ' . $calendarYear : 'Neuer Bestand';
?>
<section class="schiebenscheeten-dashboard schiebenscheeten-admin-page schiebenscheeten-events-admin">
	<header class="schiebenscheeten-dashboard__header schiebenscheeten-admin-hero">
		<div>
			<p class="schiebenscheeten-dashboard__eyebrow">Administration</p>
			<h1><?php echo Text::_('COM_SCHIEBENSCHEETEN_EVENTS_TITLE'); ?></h1>
			<p>Festjahr, Testbetrieb, Echtbetrieb, Freigaben und Live-Anzeigen zentral steuern.</p>
		</div>
		<div class="schiebenscheeten-dashboard__actions">
			<a class="btn btn-secondary" href="<?php echo $dashboardUrl; ?>"><span class="fa fa-dashboard" aria-hidden="true"></span> Übersicht</a>
			<a class="btn btn-primary" href="<?php echo $eventUrl(['new' => 1]); ?>"><span class="fa fa-plus" aria-hidden="true"></span> Neues Festjahr</a>
		</div>
	</header>

	<div class="schiebenscheeten-admin-quick-grid">
		<div class="schiebenscheeten-admin-stat is-primary">
			<span class="fa fa-calendar" aria-hidden="true"></span>
			<small>Aktiver Frontend-Bestand</small>
			<strong><?php echo $active ? htmlspecialchars($modeLabel((string) $active->operation_mode) . ' ' . (int) ($active->calendar_year ?: $active->event_year), ENT_QUOTES, 'UTF-8') : '-'; ?></strong>
			<?php if ($active && $active->operation_mode === 'test') : ?><em>TEST</em><?php endif; ?>
		</div>
		<div class="schiebenscheeten-admin-stat">
			<span class="fa <?php echo $modeIcon($operationMode); ?>" aria-hidden="true"></span>
			<small>In Bearbeitung</small>
			<strong><?php echo htmlspecialchars($selectedLabel, ENT_QUOTES, 'UTF-8'); ?></strong>
			<em><?php echo $isEditing ? 'bestehender Datensatz' : 'noch nicht gespeichert'; ?></em>
		</div>
		<div class="schiebenscheeten-admin-stat">
			<span class="fa fa-pencil" aria-hidden="true"></span>
			<small>Pfingstdienstag</small>
			<strong><?php echo $formatDate($edit->pfingstdienstag ?? ''); ?></strong>
			<em>Einschreiben</em>
		</div>
		<div class="schiebenscheeten-admin-stat">
			<span class="fa fa-refresh" aria-hidden="true"></span>
			<small>Live-Aktualisierung</small>
			<strong><?php echo !empty($edit->live_auto_refresh) ? '10 Sek.' : 'aus'; ?></strong>
			<em><?php echo !empty($edit->live_public) ? 'öffentlich' : 'intern'; ?></em>
		</div>
	</div>

	<div class="schiebenscheeten-events-layout">
		<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=events.save'); ?>" method="post" class="schiebenscheeten-dashboard-panel schiebenscheeten-events-form">
			<div class="schiebenscheeten-panel-head schiebenscheeten-panel-head--strong">
				<div>
					<h2><?php echo htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
					<span><?php echo htmlspecialchars($selectedLabel, ENT_QUOTES, 'UTF-8'); ?></span>
				</div>
				<?php if ($isEditing) : ?>
					<a class="btn btn-sm btn-secondary" href="<?php echo $eventUrl(['new' => 1]); ?>"><span class="fa fa-plus" aria-hidden="true"></span> Neu</a>
				<?php endif; ?>
			</div>

			<input type="hidden" name="original_event_year" value="<?php echo $isEditing ? (int) $edit->event_year : 0; ?>">

			<div class="schiebenscheeten-field-grid">
				<label>
					<span><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_EVENT_YEAR'); ?></span>
					<input class="form-control" type="number" name="calendar_year" min="1999" max="2100" value="<?php echo $calendarYear; ?>" required>
				</label>
				<label>
					<span>Bestand</span>
					<select class="form-select" name="operation_mode">
						<option value="test" <?php echo $operationMode === 'test' ? 'selected' : ''; ?>>Testbestand</option>
						<option value="live" <?php echo $operationMode === 'live' ? 'selected' : ''; ?>>Echtbetrieb</option>
					</select>
				</label>
				<label class="schiebenscheeten-field-grid__wide">
					<span>Titel</span>
					<input class="form-control" type="text" name="title" value="<?php echo htmlspecialchars((string) ($edit->title ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="z. B. Echtbetrieb 2026">
				</label>
				<label>
					<span><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_PFINGSTDIENSTAG'); ?></span>
					<input class="form-control" type="date" name="pfingstdienstag" value="<?php echo htmlspecialchars((string) ($edit->pfingstdienstag ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
				</label>
				<label>
					<span><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_AFTERPARTY_DATE'); ?></span>
					<input class="form-control" type="date" name="afterparty_date" value="<?php echo htmlspecialchars((string) ($edit->afterparty_date ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
				</label>
				<label>
					<span><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_MAIN_FEE'); ?></span>
					<input class="form-control" type="number" step="0.01" name="main_fee" value="<?php echo htmlspecialchars((string) ($edit->main_fee ?? '0.00'), ENT_QUOTES, 'UTF-8'); ?>">
				</label>
				<label>
					<span>Nachfeier Standard</span>
					<input class="form-control" type="number" step="0.01" name="afterparty_fee" value="<?php echo htmlspecialchars((string) ($edit->afterparty_fee ?? '0.00'), ENT_QUOTES, 'UTF-8'); ?>">
				</label>
			</div>

			<?php if ($this->rotts) : ?>
				<div class="schiebenscheeten-events-live-panel schiebenscheeten-rott-fee-panel">
					<div class="schiebenscheeten-panel-head">
						<h3>Nachfeier-Beitrag je Rott</h3>
						<span>Vorgabe für Einschreiber</span>
					</div>
					<div class="schiebenscheeten-rott-fee-grid">
						<?php foreach ($this->rotts as $rott) : ?>
							<?php
							$rottId = (int) $rott->id;
							$rottFeeValue = $this->rottFees[$rottId]->afterparty_fee ?? ($edit->afterparty_fee ?? '0.00');
							?>
							<label>
								<span><?php echo htmlspecialchars((string) $rott->title, ENT_QUOTES, 'UTF-8'); ?></span>
								<input class="form-control" type="number" step="0.01" name="afterparty_fee_rott[<?php echo $rottId; ?>]" value="<?php echo htmlspecialchars((string) $rottFeeValue, ENT_QUOTES, 'UTF-8'); ?>">
							</label>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="schiebenscheeten-switch-grid">
				<label><input type="checkbox" name="is_active" value="1" <?php echo $edit && $edit->is_active ? 'checked' : ''; ?>><span><strong>Aktiver Bestand</strong><small>Frontend verwendet dieses Jahr</small></span></label>
				<label><input type="checkbox" name="registration_open" value="1" <?php echo !$edit || $edit->registration_open ? 'checked' : ''; ?>><span><strong>Einschreiben</strong><small>Pfingstdienstag-Arbeitsplatz offen</small></span></label>
				<label><input type="checkbox" name="shooting_open" value="1" <?php echo !$edit || $edit->shooting_open ? 'checked' : ''; ?>><span><strong>Schießen</strong><small>Schießerfassung offen</small></span></label>
				<label><input type="checkbox" name="afterparty_open" value="1" <?php echo $edit && $edit->afterparty_open ? 'checked' : ''; ?>><span><strong>Nachfeier</strong><small>Nachfeier-Einschreibung offen</small></span></label>
				<label><input type="checkbox" name="live_public" value="1" <?php echo $edit && $edit->live_public ? 'checked' : ''; ?>><span><strong>Live öffentlich</strong><small>Besucher dürfen Ergebnisse sehen</small></span></label>
				<label><input type="checkbox" name="live_auto_refresh" value="1" <?php echo !$edit || $edit->live_auto_refresh ? 'checked' : ''; ?>><span><strong>Auto-Refresh</strong><small>alle 10 Sekunden</small></span></label>
				<label><input type="checkbox" name="archive_public" value="1" <?php echo $edit && $edit->archive_public ? 'checked' : ''; ?>><span><strong>Archiv öffentlich</strong><small>alte Live-Ansichten freigeben</small></span></label>
			</div>

			<div class="schiebenscheeten-events-live-panel">
				<div class="schiebenscheeten-panel-head">
					<h3>Live-Modus je Wettbewerb</h3>
					<span><?php echo count($this->competitions); ?> Wettbewerbe</span>
				</div>
				<div class="schiebenscheeten-competition-grid">
					<?php foreach ($this->competitions as $competition) : ?>
						<?php $mode = $this->competitionModes[$competition->code]->live_mode ?? 'hidden'; ?>
						<label>
							<span><?php echo htmlspecialchars($competition->title, ENT_QUOTES, 'UTF-8'); ?></span>
							<select class="form-select" name="competition_live_mode[<?php echo htmlspecialchars($competition->code, ENT_QUOTES, 'UTF-8'); ?>]">
								<option value="hidden" <?php echo $mode === 'hidden' ? 'selected' : ''; ?>><?php echo Text::_('COM_SCHIEBENSCHEETEN_LIVE_MODE_HIDDEN'); ?></option>
								<option value="instant" <?php echo $mode === 'instant' ? 'selected' : ''; ?>><?php echo Text::_('COM_SCHIEBENSCHEETEN_LIVE_MODE_INSTANT'); ?></option>
								<option value="approved" <?php echo $mode === 'approved' ? 'selected' : ''; ?>><?php echo Text::_('COM_SCHIEBENSCHEETEN_LIVE_MODE_APPROVED'); ?></option>
							</select>
						</label>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="schiebenscheeten-form-actions">
				<button class="btn btn-primary btn-lg" type="submit"><span class="fa fa-save" aria-hidden="true"></span> Festjahr speichern</button>
			</div>
			<?php echo HTMLHelper::_('form.token'); ?>
		</form>

		<aside class="schiebenscheeten-dashboard-panel schiebenscheeten-events-list">
			<div class="schiebenscheeten-panel-head schiebenscheeten-panel-head--strong">
				<div>
					<h2>Festjahre</h2>
					<span><?php echo count($this->items); ?> Bestände</span>
				</div>
			</div>
			<?php if ($isEditing) : ?>
				<?php if ($operationMode === 'test') : ?>
					<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=events.resetTest'); ?>" method="post" class="schiebenscheeten-delete-form" onsubmit="return confirm('Diesen Testbestand wirklich zurücksetzen? Einschreibungen, Schießlisten, Nachfeier, Rottpokal und Test-Personen dieses Testjahres werden gelöscht.');">
						<input type="hidden" name="event_year" value="<?php echo (int) $edit->event_year; ?>">
						<strong>Testbestand zurücksetzen</strong>
						<span>Echte Personen und historische Ausmarschlisten bleiben erhalten.</span>
						<button class="btn btn-warning" type="submit"><span class="fa fa-refresh" aria-hidden="true"></span> Testdaten löschen</button>
						<?php echo HTMLHelper::_('form.token'); ?>
					</form>
				<?php endif; ?>
				<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=events.delete'); ?>" method="post" class="schiebenscheeten-delete-form" onsubmit="return confirm('Dieses Festjahr wirklich löschen? Einschreibungen, Schießlisten, Nachfeier, Rottpokal und Importprotokolle dieses Jahres werden entfernt.');">
					<input type="hidden" name="event_year" value="<?php echo (int) $edit->event_year; ?>">
					<strong><?php echo htmlspecialchars($modeLabel($operationMode) . ' ' . $calendarYear, ENT_QUOTES, 'UTF-8'); ?> löschen</strong>
					<span>Personen und Ausmarschhistorie bleiben erhalten.</span>
					<button class="btn btn-danger" type="submit"><span class="fa fa-trash" aria-hidden="true"></span> Festjahr löschen</button>
					<?php echo HTMLHelper::_('form.token'); ?>
				</form>
			<?php endif; ?>
			<?php if ($this->items) : ?>
				<div class="schiebenscheeten-event-cards">
					<?php foreach ($this->items as $item) : ?>
						<?php
						$itemYear = (int) ($item->calendar_year ?: $item->event_year);
						$isSelected = $edit && (int) $edit->event_year === (int) $item->event_year;
						?>
						<a class="schiebenscheeten-event-card <?php echo $isSelected ? 'is-selected' : ''; ?> <?php echo $item->is_active ? 'is-active' : ''; ?>" href="<?php echo $eventUrl(['event_year' => (int) $item->event_year]); ?>">
							<span class="fa <?php echo $modeIcon((string) $item->operation_mode); ?>" aria-hidden="true"></span>
							<strong><?php echo htmlspecialchars($modeLabel((string) $item->operation_mode) . ' ' . $itemYear, ENT_QUOTES, 'UTF-8'); ?></strong>
							<small><?php echo htmlspecialchars((string) $item->title, ENT_QUOTES, 'UTF-8'); ?></small>
							<em><?php echo $item->is_active ? 'aktiv' : 'bearbeiten'; ?></em>
						</a>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p class="schiebenscheeten-muted">Noch keine Festjahre angelegt.</p>
			<?php endif; ?>
		</aside>
	</div>

	<div class="schiebenscheeten-dashboard-panel">
		<div class="schiebenscheeten-panel-head">
			<h2>Festjahr-Details</h2>
			<span><?php echo count($this->items); ?> Einträge</span>
		</div>
		<div class="table-responsive">
			<table class="table table-striped schiebenscheeten-dashboard-table schiebenscheeten-events-table">
				<thead>
					<tr>
						<th><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_EVENT_YEAR'); ?></th>
						<th>Bestand</th>
						<th>Titel</th>
						<th>Status</th>
						<th><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_PFINGSTDIENSTAG'); ?></th>
						<th><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_MAIN_FEE'); ?></th>
						<th><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_AFTERPARTY_DATE'); ?></th>
						<th>Live</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($this->items as $item) : ?>
						<tr>
							<td><strong><?php echo (int) ($item->calendar_year ?: $item->event_year); ?></strong></td>
							<td>
								<span class="schiebenscheeten-live-state is-<?php echo $item->operation_mode === 'test' ? 'approved' : 'instant'; ?>"><?php echo htmlspecialchars($modeLabel((string) $item->operation_mode), ENT_QUOTES, 'UTF-8'); ?></span>
							</td>
							<td><?php echo htmlspecialchars((string) $item->title, ENT_QUOTES, 'UTF-8'); ?></td>
							<td>
								<?php if ($item->is_active) : ?><span class="schiebenscheeten-status is-ok"><span class="fa fa-check" aria-hidden="true"></span> aktiv</span><?php else : ?><span class="schiebenscheeten-status is-muted">inaktiv</span><?php endif; ?>
							</td>
							<td><?php echo $formatDate($item->pfingstdienstag); ?></td>
							<td><?php echo $formatMoney($item->main_fee); ?></td>
							<td><?php echo $formatDate($item->afterparty_date); ?></td>
							<td><?php echo $boolText($item->live_public); ?> · <?php echo $item->live_auto_refresh ? '10 Sek.' : 'aus'; ?></td>
							<td>
								<div class="schiebenscheeten-events-actions">
									<a class="btn btn-sm btn-secondary" href="<?php echo $eventUrl(['event_year' => (int) $item->event_year]); ?>"><span class="fa fa-pencil" aria-hidden="true"></span> Bearbeiten</a>
									<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=events.delete'); ?>" method="post" onsubmit="return confirm('Dieses Festjahr wirklich löschen? Einschreibungen, Schießlisten, Nachfeier, Rottpokal und Importprotokolle dieses Jahres werden entfernt.');">
										<input type="hidden" name="event_year" value="<?php echo (int) $item->event_year; ?>">
										<button class="btn btn-sm btn-danger" type="submit"><span class="fa fa-trash" aria-hidden="true"></span> Löschen</button>
										<?php echo HTMLHelper::_('form.token'); ?>
									</form>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<div class="schiebenscheeten-dashboard-panel">
		<div class="schiebenscheeten-panel-head">
			<h2>Wettbewerbe</h2>
			<span>Regelbasis</span>
		</div>
		<div class="table-responsive">
			<table class="table table-striped schiebenscheeten-dashboard-table">
				<thead>
					<tr>
						<th>Code</th>
						<th>Name</th>
						<th>Live-Modus</th>
						<th>Regel</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($this->competitions as $competition) : ?>
						<?php $mode = (string) ($this->competitionModes[$competition->code]->live_mode ?? 'hidden'); ?>
						<tr>
							<td><?php echo htmlspecialchars($competition->code, ENT_QUOTES, 'UTF-8'); ?></td>
							<td><strong><?php echo htmlspecialchars($competition->title, ENT_QUOTES, 'UTF-8'); ?></strong></td>
							<td><span class="schiebenscheeten-live-state is-<?php echo htmlspecialchars($mode, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($liveModeLabel($mode), ENT_QUOTES, 'UTF-8'); ?></span></td>
							<td><?php echo htmlspecialchars((string) $competition->description, ENT_QUOTES, 'UTF-8'); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
