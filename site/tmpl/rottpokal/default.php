<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

$data = $this->data;
$event = $data['event'];
$eventYearLabel = (int) ($event->calendar_year ?: $event->event_year);
$isTestEvent = (($event->operation_mode ?? '') === 'test');
$itemId = RouteService::itemId();
$itemIdQuery = RouteService::itemIdQuery($itemId);
$startUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=start' . $itemIdQuery);
$selectedRott = ((int) $data['rott_id'] > 0 && isset($data['rotts'][$data['rott_id']])) ? $data['rotts'][$data['rott_id']]->title : 'Alle Rotts';
$canViewResults = !empty($data['can_view_results']);
$searchEndpoint = RouteService::route('index.php?option=com_schiebenscheeten' . $itemIdQuery . '&task=rottpokal.search&format=json&tmpl=component&event_year=' . (int) $event->event_year, false);
$totalShooters = 0;
$bestScore = 0.0;
$standingsByRott = [];
$entriesByRott = [];
$buildUrl = static fn(array $params = []): string => RouteService::view('rottpokal', array_merge(['event_year' => (int) $event->event_year], $params));

foreach ($data['standings'] as $row) {
	$totalShooters += (int) $row->shooters;
	$bestScore = max($bestScore, (float) $row->score_total);
	$standingsByRott[(int) $row->id] = $row;
}

foreach ($data['rotts'] as $rottOption) {
	if ((int) $data['rott_id'] > 0 && (int) $data['rott_id'] !== (int) $rottOption->id) {
		continue;
	}

	$entriesByRott[(int) $rottOption->id] = [
		'rott' => $rottOption,
		'entries' => [],
	];
}

foreach ($data['entries'] as $entry) {
	$rottId = (int) $entry->rott_id;

	if (!isset($entriesByRott[$rottId])) {
		$entriesByRott[$rottId] = [
			'rott' => (object) ['id' => $rottId, 'title' => $entry->rott_title],
			'entries' => [],
		];
	}

	$entriesByRott[$rottId]['entries'][] = $entry;
}
?>
<section class="schiebenscheeten-app schiebenscheeten-registration schiebenscheeten-rottpokal-workspace">
	<header class="schiebenscheeten-registration-hero">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow">Schießstand</p>
			<h1>Rottpokal</h1>
			<p>Montag · 50-Meter-Stand · Schiebenscheeten <?php echo $eventYearLabel; ?> <?php echo $isTestEvent ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?></p>
		</div>
		<div class="schiebenscheeten-rott-context">
			<span>Auswahl</span>
			<strong><?php echo htmlspecialchars((string) $selectedRott, ENT_QUOTES, 'UTF-8'); ?></strong>
		</div>
	</header>

	<div class="schiebenscheeten-registration-toolbar">
		<a class="btn btn-secondary" href="<?php echo $startUrl; ?>"><span class="fa fa-home" aria-hidden="true"></span> Startseite</a>
		<form action="<?php echo Route::_('index.php'); ?>" method="get" class="schiebenscheeten-inline-form schiebenscheeten-compact-filter">
			<input type="hidden" name="option" value="com_schiebenscheeten">
			<input type="hidden" name="view" value="rottpokal">
			<input type="hidden" name="rott_id" value="<?php echo (int) $data['rott_id']; ?>">
			<?php if ($itemId > 0) : ?><input type="hidden" name="Itemid" value="<?php echo $itemId; ?>"><?php endif; ?>
			<label>Jahr
				<select name="event_year">
					<?php foreach ($data['events'] as $eventOption) : ?>
						<?php $optionLabel = (int) ($eventOption->calendar_year ?: $eventOption->event_year) . (($eventOption->operation_mode ?? '') === 'test' ? ' TEST' : ''); ?>
						<option value="<?php echo (int) $eventOption->event_year; ?>" <?php echo (int) $event->event_year === (int) $eventOption->event_year ? 'selected' : ''; ?>><?php echo htmlspecialchars($optionLabel, ENT_QUOTES, 'UTF-8'); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<button class="btn btn-primary" type="submit"><span class="fa fa-list" aria-hidden="true"></span> Anzeigen</button>
		</form>
		<span class="schiebenscheeten-muted">6 Schützen je Rott · 5 ganze Ringe · Ergebnis geheim bis zur Proklamation</span>
	</div>

	<nav class="schiebenscheeten-rottpokal-switcher" aria-label="Rott auswählen">
		<?php if ($data['can_all']) : ?>
			<a class="<?php echo (int) $data['rott_id'] === 0 ? 'is-active' : ''; ?>" href="<?php echo $buildUrl(); ?>">
				<strong>Alle Rotts</strong>
				<span><?php echo $totalShooters; ?> / 24</span>
			</a>
		<?php endif; ?>
		<?php foreach ($data['rotts'] as $rott) : ?>
			<?php if (!$data['can_all'] && (int) $data['rott_id'] !== (int) $rott->id) : ?>
				<?php continue; ?>
			<?php endif; ?>
			<?php $standing = $standingsByRott[(int) $rott->id] ?? null; ?>
			<a class="<?php echo (int) $data['rott_id'] === (int) $rott->id ? 'is-active' : ''; ?>" href="<?php echo $buildUrl(['rott_id' => (int) $rott->id]); ?>">
				<strong><?php echo htmlspecialchars((string) $rott->title, ENT_QUOTES, 'UTF-8'); ?></strong>
				<span><?php echo $standing ? (int) $standing->shooters : 0; ?> / 6</span>
			</a>
		<?php endforeach; ?>
	</nav>

	<div class="schiebenscheeten-summary-grid">
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-users" aria-hidden="true"></span>
			<strong><?php echo $totalShooters; ?> / 24</strong>
			<small>Schützen erfasst</small>
		</div>
		<?php if ($canViewResults) : ?>
			<div class="schiebenscheeten-kpi">
				<span class="fa fa-trophy" aria-hidden="true"></span>
				<strong><?php echo number_format($bestScore, 0, ',', '.'); ?></strong>
				<small>höchste Rott-Summe nach Streichergebnis</small>
			</div>
		<?php else : ?>
			<div class="schiebenscheeten-kpi">
				<span class="fa fa-lock" aria-hidden="true"></span>
				<strong>Geheim</strong>
				<small>Ergebnis erst zur Proklamation</small>
			</div>
		<?php endif; ?>
		<?php foreach ($data['standings'] as $row) : ?>
			<div class="schiebenscheeten-kpi">
				<span class="fa fa-flag" aria-hidden="true"></span>
				<?php if ($canViewResults) : ?>
					<strong><?php echo number_format((float) $row->score_total, 0, ',', '.'); ?></strong>
					<small><?php echo htmlspecialchars($row->title, ENT_QUOTES, 'UTF-8'); ?> · <?php echo (int) $row->shooters; ?> / 6<?php echo (float) $row->strike_score > 0 ? ' · Streicher ' . number_format((float) $row->strike_score, 0, ',', '.') : ''; ?></small>
				<?php else : ?>
					<strong><?php echo (int) $row->shooters; ?> / 6</strong>
					<small><?php echo htmlspecialchars($row->title, ENT_QUOTES, 'UTF-8'); ?> · Ergebnis verborgen</small>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ($data['can_capture']) : ?>
		<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=rottpokal.addEntry' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-registration-table-panel schiebenscheeten-rottpokal-add">
			<div class="schiebenscheeten-panel-head">
				<h2>Schütze zur Mannschaft hinzufügen</h2>
				<span>Schnellsuche aus der Personen-Datenbank</span>
			</div>
			<div class="schiebenscheeten-rottpokal-search-grid">
				<input type="hidden" name="event_year" value="<?php echo (int) $event->event_year; ?>">
				<input type="hidden" name="participant_id" id="schiebenscheeten-rottpokal-participant-id" value="">
				<label>Rott
					<select name="rott_id" id="schiebenscheeten-rottpokal-rott" required>
						<option value="">Rott wählen</option>
						<?php foreach ($data['rotts'] as $rott) : ?>
							<option value="<?php echo (int) $rott->id; ?>" <?php echo (int) $data['rott_id'] === (int) $rott->id ? 'selected' : ''; ?>><?php echo htmlspecialchars($rott->title, ENT_QUOTES, 'UTF-8'); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label>Person suchen
					<input type="search" id="schiebenscheeten-rottpokal-search" placeholder="Name tippen, Treffer erscheinen sofort" autocomplete="off">
				</label>
				<button class="btn btn-success" type="submit" id="schiebenscheeten-rottpokal-add-button" disabled><span class="fa fa-plus" aria-hidden="true"></span> Zur Mannschaft</button>
			</div>
			<div id="schiebenscheeten-rottpokal-selected" class="schiebenscheeten-rottpokal-selected" hidden></div>
			<div id="schiebenscheeten-rottpokal-results" class="schiebenscheeten-quick-results schiebenscheeten-rottpokal-results" aria-live="polite"></div>
			<?php echo HTMLHelper::_('form.token'); ?>
		</form>
	<?php endif; ?>

	<div class="schiebenscheeten-registration-table-panel schiebenscheeten-rottpokal-list-panel">
		<div class="schiebenscheeten-panel-head">
			<h2>Rottpokal-Schießliste</h2>
			<span>5 Schüsse je Schütze · Top 3 automatisch</span>
		</div>
		<div class="schiebenscheeten-rottpokal-teams">
			<?php foreach ($entriesByRott as $rottId => $team) : ?>
				<?php $standing = $standingsByRott[$rottId] ?? null; ?>
				<section class="schiebenscheeten-rottpokal-team">
					<header class="schiebenscheeten-rottpokal-team__head">
						<div>
							<span>Rottpokal-Team</span>
							<strong><?php echo htmlspecialchars((string) $team['rott']->title, ENT_QUOTES, 'UTF-8'); ?></strong>
						</div>
						<div class="schiebenscheeten-rottpokal-team__stats">
							<em><?php echo count($team['entries']); ?> / 6</em>
							<?php if ($canViewResults && $standing) : ?>
								<small><?php echo number_format((float) $standing->score_total, 0, ',', '.'); ?> Mannschaft</small>
							<?php else : ?>
								<small>Ergebnis verborgen</small>
							<?php endif; ?>
						</div>
					</header>

					<?php if (!$team['entries']) : ?>
						<p class="schiebenscheeten-rottpokal-empty">Noch keine Schützen erfasst.</p>
					<?php endif; ?>

					<div class="schiebenscheeten-rottpokal-entries">
						<?php foreach ($team['entries'] as $entry) : ?>
							<?php
							$rank = (int) ($entry->computed_rank_in_rott ?? $entry->rank_in_rott ?? 0);
							$isTopThree = !empty($entry->computed_top_three) || !empty($entry->top_three);
							$isComplete = (int) $entry->shot_count >= 5;
							?>
							<article class="schiebenscheeten-rottpokal-entry<?php echo !empty($entry->is_strike) ? ' is-strike' : ''; ?><?php echo $isTopThree ? ' is-top-three' : ''; ?>">
								<div class="schiebenscheeten-rottpokal-entry__person">
									<strong><?php echo htmlspecialchars($entry->lastname . ', ' . $entry->firstname, ENT_QUOTES, 'UTF-8'); ?></strong>
									<span>
										<?php if ($canViewResults) : ?>
											Summe <?php echo number_format((float) $entry->score_total, 0, ',', '.'); ?>
											<?php echo $rank > 0 ? ' · Platz ' . $rank : ''; ?>
										<?php else : ?>
											<?php echo (int) $entry->shot_count; ?> / 5 Schüsse erfasst
										<?php endif; ?>
									</span>
									<div class="schiebenscheeten-rottpokal-entry__badges">
										<?php if ($isTopThree) : ?><span class="schiebenscheeten-pill">Top 3 automatisch</span><?php endif; ?>
										<?php if (!empty($entry->is_strike)) : ?><span class="schiebenscheeten-pill is-warning">Streichergebnis</span><?php endif; ?>
										<?php if (!$isComplete) : ?><span class="schiebenscheeten-pill is-warning"><?php echo (int) $entry->shot_count; ?> / 5</span><?php endif; ?>
										<?php if (!empty($entry->manual_locked)) : ?><span class="schiebenscheeten-pill is-warning">manuell gesperrt</span><?php endif; ?>
									</div>
								</div>

								<?php if ($data['can_capture']) : ?>
									<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=rottpokal.saveShot' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-rottpokal-shot-strip">
										<input type="hidden" name="entry_id" value="<?php echo (int) $entry->id; ?>">
										<input type="hidden" name="event_year" value="<?php echo (int) $event->event_year; ?>">
										<input type="hidden" name="rott_id" value="<?php echo (int) $data['rott_id']; ?>">
										<?php for ($shotNo = 1; $shotNo <= 5; $shotNo++) : ?>
											<label>
												<span><?php echo $shotNo; ?></span>
												<input type="number" name="shots[<?php echo $shotNo; ?>]" min="0" max="12" step="1" inputmode="numeric" value="<?php echo htmlspecialchars((string) ($entry->shot_values[$shotNo] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Schuss <?php echo $shotNo; ?>">
											</label>
										<?php endfor; ?>
										<button class="btn btn-primary schiebenscheeten-rottpokal-save-icon" type="submit" aria-label="Schüsse speichern" title="Schüsse speichern"><span class="fa fa-save" aria-hidden="true"></span></button>
										<?php echo HTMLHelper::_('form.token'); ?>
									</form>

									<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=rottpokal.saveFlags' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-rottpokal-lock-form">
										<input type="hidden" name="entry_id" value="<?php echo (int) $entry->id; ?>">
										<input type="hidden" name="event_year" value="<?php echo (int) $event->event_year; ?>">
										<input type="hidden" name="rott_id" value="<?php echo (int) $data['rott_id']; ?>">
										<label class="schiebenscheeten-checkbox"><input type="checkbox" name="participated" value="1" <?php echo $entry->participated ? 'checked' : ''; ?>> Teilnehmer</label>
										<label class="schiebenscheeten-checkbox"><input type="checkbox" name="manual_locked" value="1" <?php echo $entry->manual_locked ? 'checked' : ''; ?>> manuell gesperrt</label>
										<label>gesperrt bis <input type="number" name="lock_until_year" value="<?php echo htmlspecialchars((string) $entry->lock_until_year, ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo $eventYearLabel + 1; ?>"></label>
										<button class="btn btn-secondary schiebenscheeten-rottpokal-save-icon" type="submit" aria-label="Sperre speichern" title="Sperre speichern"><span class="fa fa-save" aria-hidden="true"></span></button>
										<?php echo HTMLHelper::_('form.token'); ?>
									</form>
								<?php else : ?>
									<div class="schiebenscheeten-rottpokal-shot-readonly">
										<?php for ($shotNo = 1; $shotNo <= 5; $shotNo++) : ?>
											<span><?php echo htmlspecialchars((string) ($entry->shot_values[$shotNo] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></span>
										<?php endfor; ?>
									</div>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endforeach; ?>
		</div>
	</div>

	<?php if ($data['locked']) : ?>
		<div class="schiebenscheeten-registration-table-panel">
			<div class="schiebenscheeten-panel-head">
				<h2>Gesperrte Rottpokal-Schützen</h2>
				<span><?php echo count($data['locked']); ?> Treffer</span>
			</div>
			<div class="schiebenscheeten-lock-list">
				<?php foreach ($data['locked'] as $locked) : ?>
					<span class="schiebenscheeten-mode-badge"><?php echo htmlspecialchars($locked->lastname . ', ' . $locked->firstname . ' (' . $locked->rott_title . ')', ENT_QUOTES, 'UTF-8'); ?></span>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
<?php if ($data['can_capture']) : ?>
	<script>
	document.addEventListener('DOMContentLoaded', () => {
		const endpoint = <?php echo json_encode($searchEndpoint); ?>;
		const input = document.getElementById('schiebenscheeten-rottpokal-search');
		const results = document.getElementById('schiebenscheeten-rottpokal-results');
		const selected = document.getElementById('schiebenscheeten-rottpokal-selected');
		const participantId = document.getElementById('schiebenscheeten-rottpokal-participant-id');
		const rott = document.getElementById('schiebenscheeten-rottpokal-rott');
		const submit = document.getElementById('schiebenscheeten-rottpokal-add-button');

		if (!input || !results || !selected || !participantId || !rott || !submit) {
			return;
		}

		let controller = null;
		let timer = null;
		const escapeHtml = (value) => String(value || '').replace(/[&<>"']/g, (char) => ({
			'&': '&amp;',
			'<': '&lt;',
			'>': '&gt;',
			'"': '&quot;',
			"'": '&#039;'
		}[char]));
		const resetSelection = () => {
			participantId.value = '';
			submit.disabled = true;
			selected.hidden = true;
			selected.innerHTML = '';
		};
		const selectItem = (item) => {
			if (!item || item.locked || item.already_selected) {
				return;
			}

			if ((!rott.value || rott.value === '0') && item.rott_id) {
				rott.value = String(item.rott_id);
			}

			participantId.value = item.id;
			submit.disabled = false;
			selected.hidden = false;
			selected.innerHTML = `<strong>${escapeHtml(item.name)}</strong><span>${escapeHtml(item.current_rott || '-')} · ${escapeHtml(item.city || '-')} · seit ${escapeHtml(item.marched_since_year || '-')}</span>`;
		};
		const render = (items) => {
			if (!items.length) {
				results.innerHTML = '<div class="schiebenscheeten-quick-empty">Keine Treffer</div>';
				return;
			}

			results.innerHTML = items.map((item) => {
				const disabled = item.locked || item.already_selected;
				const badge = item.already_selected
					? '<span class="schiebenscheeten-pill is-warning">bereits in der Liste</span>'
					: (item.locked ? '<span class="schiebenscheeten-pill is-warning">gesperrt</span>' : '<span class="schiebenscheeten-pill">auswählbar</span>');

				return `<button type="button" class="schiebenscheeten-quick-item" data-person-id="${item.id}"${disabled ? ' disabled' : ''}>
					<strong>${escapeHtml(item.name)}</strong>
					<span>${escapeHtml(item.current_rott || '-')} · ${escapeHtml(item.city || '-')} · seit ${escapeHtml(item.marched_since_year || '-')}</span>
					<span class="schiebenscheeten-result-pills">${badge}</span>
				</button>`;
			}).join('');
			results.querySelectorAll('[data-person-id]').forEach((button) => {
				const item = items.find((entry) => String(entry.id) === button.dataset.personId);
				button.addEventListener('click', () => selectItem(item));
			});
		};
		const search = () => {
			const value = input.value.trim();
			resetSelection();

			if (value.length < 2) {
				results.innerHTML = '';
				return;
			}

			if (controller) {
				controller.abort();
			}

			controller = new AbortController();
			results.innerHTML = '<div class="schiebenscheeten-quick-empty">Suche...</div>';
			fetch(`${endpoint}&rott_id=${encodeURIComponent(rott.value || '0')}&q=${encodeURIComponent(value)}`, {
				signal: controller.signal,
				headers: {
					'Accept': 'application/json',
					'X-Requested-With': 'XMLHttpRequest'
				}
			})
				.then(async (response) => {
					const text = await response.text();
					let payload = null;

					try {
						payload = JSON.parse(text);
					} catch (parseError) {
						const message = text
							.replace(/<script[\s\S]*?<\/script>/gi, ' ')
							.replace(/<style[\s\S]*?<\/style>/gi, ' ')
							.replace(/<[^>]+>/g, ' ')
							.replace(/\s+/g, ' ')
							.trim();

						throw new Error(message ? message.slice(0, 180) : 'Die Suche hat keine JSON-Antwort geliefert.');
					}

					if (!response.ok || payload.error) {
						throw new Error(payload.error || `HTTP ${response.status}`);
					}

					return payload;
				})
				.then((payload) => render(payload.items || []))
				.catch((error) => {
					if (error.name !== 'AbortError') {
						results.innerHTML = `<div class="schiebenscheeten-quick-empty">Suche nicht verfügbar: ${escapeHtml(error.message)}</div>`;
					}
				});
		};

		input.addEventListener('input', () => {
			window.clearTimeout(timer);
			timer = window.setTimeout(search, 120);
		});
		input.addEventListener('keydown', (event) => {
			if (event.key === 'Enter' && results.querySelector('button:not(:disabled)')) {
				event.preventDefault();
				results.querySelector('button:not(:disabled)').click();
			}
		});
		rott.addEventListener('change', search);
	});
	</script>
<?php endif; ?>
