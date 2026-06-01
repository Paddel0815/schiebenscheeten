<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\DateTimeService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$data = $this->data;
$event = $data['event'];
$eventContext = $data['event_context'] ?? [];
$roles = $data['roles'];
$counts = $data['counts'];
$rott = $data['rott'];
$eventYearLabel = $event ? (int) ($event->calendar_year ?: $event->event_year) : '';
$isTestEvent = $event && (($event->operation_mode ?? '') === 'test');
$eventMode = (string) ($eventContext['mode'] ?? ($isTestEvent ? 'test' : 'live'));
$hasTestEvent = !empty($eventContext['has_test']);
$itemId = RouteService::itemId();
$itemIdQuery = RouteService::itemIdQuery($itemId);
$returnUrl = base64_encode(Uri::getInstance()->toString());
$buildUrl = static fn(string $view, array $params = []): string => RouteService::view($view, $params);
$primaryCompetition = null;

foreach ($data['competitions'] as $competition) {
	if ((string) $competition->code === '2') {
		$primaryCompetition = $competition;
		break;
	}

	if (!$primaryCompetition && (string) $competition->code !== 'RP') {
		$primaryCompetition = $competition;
	}
}

$primaryCompetitionCode = $primaryCompetition ? (string) $primaryCompetition->code : '2';
$primaryCompetitionTitle = $primaryCompetition ? (string) ($primaryCompetition->short_title ?: $primaryCompetition->title) : 'König';
$canRottWorkspace = $roles['is_korporal'] || $roles['can_edit_honors'] || $roles['is_rott_officer'] || $roles['can_view_all'];
$canShoot = !empty($data['shooting_competitions']);
$canRottpokal = $roles['can_capture_rottpokal'] || $roles['is_korporal'] || $roles['is_rott_officer'] || $roles['can_view_all'];
$marchlistParams = $event ? ['year' => (int) ($event->calendar_year ?: $event->event_year)] : [];

if (!empty($data['rott_id'])) {
	$marchlistParams['rott_id'] = (int) $data['rott_id'];
}

$printScopeParams = [];

if (!$roles['can_print_all'] && !empty($data['rott_id'])) {
	$printScopeParams['rott_id'] = (int) $data['rott_id'];
}

$cashScopeParams = !empty($data['rott_id']) ? ['rott_id' => (int) $data['rott_id']] : $printScopeParams;
$recruitLabel = static function ($count): string {
	$count = (int) $count;

	return $count === 1 ? '1 Rekrut' : $count . ' Rekruten';
};
?>
<section class="schiebenscheeten-app schiebenscheeten-registration schiebenscheeten-start">
	<header class="schiebenscheeten-registration-hero">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow">Frontend</p>
			<h1><?php echo Text::_('COM_SCHIEBENSCHEETEN_START_TITLE'); ?></h1>
			<p>
				<?php echo $event ? 'Schiebenscheeten ' . $eventYearLabel : Text::_('COM_SCHIEBENSCHEETEN_ERROR_NO_ACTIVE_EVENT'); ?>
				<?php echo $isTestEvent ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?>
			</p>
			<?php if ($data['role_labels']) : ?>
				<div class="schiebenscheeten-start-roles" aria-label="Deine Funktionen">
					<?php foreach ($data['role_labels'] as $label) : ?>
						<span class="schiebenscheeten-pill"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<div class="schiebenscheeten-hero-stats schiebenscheeten-hero-stats--compact">
			<div class="schiebenscheeten-hero-current">
				<span>Dein Bereich</span>
				<strong><?php echo $rott ? htmlspecialchars((string) $rott->title, ENT_QUOTES, 'UTF-8') : ($roles['can_view_all'] ? 'Alle Rotts' : 'Kein Rott'); ?></strong>
				<em><?php echo (int) $counts->registrations; ?> Einschreibungen · <?php echo $recruitLabel($counts->recruits ?? 0); ?></em>
			</div>
			<div class="schiebenscheeten-hero-total">
				<span>Stand</span>
				<strong><?php echo htmlspecialchars((string) ($data['loaded_at_label'] ?? DateTimeService::format($data['loaded_at'], 'H:i')), ENT_QUOTES, 'UTF-8'); ?></strong>
			</div>
		</div>
	</header>

	<section class="schiebenscheeten-mode-switch<?php echo $isTestEvent ? ' is-test' : ' is-live'; ?>" aria-label="Arbeitsmodus">
		<div>
			<span class="fa <?php echo $isTestEvent ? 'fa-flask' : 'fa-check-circle'; ?>" aria-hidden="true"></span>
			<div>
				<strong><?php echo $isTestEvent ? 'Du arbeitest im Testbetrieb' : 'Du arbeitest im Echtbetrieb'; ?></strong>
				<small><?php echo $isTestEvent ? 'Änderungen landen im Testjahr und können zurückgesetzt werden.' : 'Änderungen landen in den Echtdaten des freigegebenen Jahres.'; ?></small>
			</div>
		</div>
		<div class="schiebenscheeten-mode-switch__actions">
			<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=context.switchMode' . $itemIdQuery); ?>" method="post" data-mode-switch data-confirm-first="Du wechselst in den ECHTBETRIEB. Ab jetzt bearbeitest du Echtdaten." data-confirm-second="Wirklich in den ECHTBETRIEB wechseln?">
				<input type="hidden" name="mode" value="live">
				<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">
				<button type="submit" class="btn <?php echo $eventMode === 'live' ? 'btn-primary' : 'btn-secondary'; ?>" <?php echo $eventMode === 'live' ? 'disabled' : ''; ?>><span class="fa fa-check-circle" aria-hidden="true"></span> Echtbetrieb</button>
				<?php echo HTMLHelper::_('form.token'); ?>
			</form>
			<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=context.switchMode' . $itemIdQuery); ?>" method="post" data-mode-switch data-confirm-first="Du wechselst in den TESTBETRIEB. Alle Erfassungen sind Übungsdaten." data-confirm-second="Wirklich in den TESTBETRIEB wechseln? Prüfe danach den Hinweisbalken.">
				<input type="hidden" name="mode" value="test">
				<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">
				<button type="submit" class="btn <?php echo $eventMode === 'test' ? 'btn-primary' : 'btn-secondary'; ?>" <?php echo !$hasTestEvent || $eventMode === 'test' ? 'disabled' : ''; ?>><span class="fa fa-flask" aria-hidden="true"></span> Testbetrieb</button>
				<?php echo HTMLHelper::_('form.token'); ?>
			</form>
		</div>
	</section>

	<?php if ($data['rott_stats']) : ?>
		<div class="schiebenscheeten-start-rotts" aria-label="Einschreibungen nach Rott">
			<?php foreach ($data['rott_stats'] as $stat) : ?>
				<div class="schiebenscheeten-hero-rott<?php echo !empty($stat['is_current']) ? ' is-current' : ''; ?>">
					<span><?php echo htmlspecialchars((string) $stat['title'], ENT_QUOTES, 'UTF-8'); ?></span>
					<strong><?php echo (int) $stat['registrations']; ?></strong>
					<small><?php echo $recruitLabel($stat['recruits'] ?? 0); ?></small>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if (!$event) : ?>
		<p class="alert alert-warning"><?php echo Text::_('COM_SCHIEBENSCHEETEN_ERROR_NO_ACTIVE_EVENT'); ?></p>
	<?php endif; ?>

	<div class="schiebenscheeten-start-layout">
		<?php if ($roles['can_register']) : ?>
			<section class="schiebenscheeten-start-section">
				<div class="schiebenscheeten-panel-head">
					<h2><span class="fa fa-pencil" aria-hidden="true"></span> Einschreiben</h2>
					<span>Pfingstdienstag und Nachfeier</span>
				</div>
				<div class="schiebenscheeten-start-grid">
					<a class="schiebenscheeten-start-card is-primary" href="<?php echo $buildUrl('registration'); ?>">
						<span class="fa fa-pencil" aria-hidden="true"></span>
						<strong>Einschreiben</strong>
						<small>Schnellsuche, Personendaten und Wettbewerbe erfassen.</small>
						<em><?php echo $event && (int) $event->registration_open === 1 ? 'geöffnet' : 'geschlossen'; ?></em>
					</a>
					<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('registrations'); ?>">
						<span class="fa fa-list" aria-hidden="true"></span>
						<strong>Eingeschriebene</strong>
						<small>Rottliste des laufenden Jahres prüfen und korrigieren.</small>
						<em><?php echo (int) $counts->registrations; ?> Personen · <?php echo $recruitLabel($counts->recruits ?? 0); ?></em>
					</a>
					<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('peoplelist'); ?>">
						<span class="fa fa-address-book" aria-hidden="true"></span>
						<strong>Rottliste</strong>
						<small>Personen, Ausmarschhistorie und Jubilare ansehen; vorausgewählt ist dein Rott.</small>
						<em>alle Rotts wählbar</em>
					</a>
					<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('afterparty'); ?>">
						<span class="fa fa-users" aria-hidden="true"></span>
						<strong>Nachfeier</strong>
						<small>Teilnahme und Betrag für die Nachfeier erfassen.</small>
						<em><?php echo $event && (int) $event->afterparty_open === 1 ? 'geöffnet' : 'geschlossen'; ?></em>
					</a>
					<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('afterpartyregistrations'); ?>">
						<span class="fa fa-list" aria-hidden="true"></span>
						<strong>Nachfeier-Teilnehmer</strong>
						<small>Rottliste der Nachfeier prüfen und korrigieren.</small>
						<em><?php echo $eventYearLabel; ?></em>
					</a>
				</div>
			</section>
		<?php endif; ?>

		<?php if ($roles['can_print_rott']) : ?>
			<section class="schiebenscheeten-start-section">
				<div class="schiebenscheeten-panel-head">
					<h2><span class="fa fa-print" aria-hidden="true"></span> Drucklisten</h2>
					<span><?php echo $roles['can_print_all'] ? 'alle Rotts' : 'dein Rott'; ?></span>
				</div>
				<div class="schiebenscheeten-start-grid">
					<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('printview', array_merge(['type' => 'registrations'], $printScopeParams)); ?>">
						<span class="fa fa-list" aria-hidden="true"></span>
						<strong>Ausmarschliste</strong>
						<small>A4-Liste ohne Kasse: Nachname, Vorname und Rott.</small>
						<em><?php echo $roles['can_print_all'] ? 'alle Rotts' : 'Rott'; ?></em>
					</a>
					<?php if ($roles['can_print_money']) : ?>
						<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('printview', array_merge(['type' => 'cash'], $cashScopeParams)); ?>">
							<span class="fa fa-eur" aria-hidden="true"></span>
							<strong>Kassenliste</strong>
							<small>Ausmarschliste mit Beitrag und Summe; Spenden nur in eigener Liste.</small>
							<em><?php echo !empty($data['rott_id']) ? 'dein Rott' : ($roles['can_print_all'] ? 'alle Rotts' : 'dein Rott'); ?></em>
						</a>
					<?php endif; ?>
					<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('printview', array_merge(['type' => 'afterparty'], $printScopeParams)); ?>">
						<span class="fa fa-users" aria-hidden="true"></span>
						<strong>Nachfeier Liste</strong>
						<small>A4-Liste der Nachfeier-Teilnehmer.</small>
						<em><?php echo $roles['can_print_all'] ? 'alle Rotts' : 'Rott'; ?></em>
					</a>
					<?php if ($roles['can_print_money']) : ?>
						<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('printview', array_merge(['type' => 'afterparty_cash'], $cashScopeParams)); ?>">
							<span class="fa fa-eur" aria-hidden="true"></span>
							<strong>Nachfeier Kasse</strong>
							<small>Nachfeier-Liste mit Beitrag und Spenden.</small>
							<em><?php echo !empty($data['rott_id']) ? 'dein Rott' : ($roles['can_print_all'] ? 'alle Rotts' : 'dein Rott'); ?></em>
						</a>
					<?php endif; ?>
					<?php foreach ($data['competitions'] as $competition) : ?>
						<?php if ((string) $competition->code === 'RP') : ?>
							<?php continue; ?>
						<?php endif; ?>
						<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('printview', array_merge(['type' => 'shooting', 'competition_code' => (string) $competition->code], $printScopeParams)); ?>">
							<span class="fa fa-bullseye" aria-hidden="true"></span>
							<strong><?php echo htmlspecialchars((string) ($competition->short_title ?: $competition->title), ENT_QUOTES, 'UTF-8'); ?></strong>
							<small>A4-Schießliste mit 3 Schüssen und 3 Umschießen.</small>
							<em>Druck</em>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ($canRottWorkspace) : ?>
			<section class="schiebenscheeten-start-section">
				<div class="schiebenscheeten-panel-head">
					<h2><span class="fa fa-users" aria-hidden="true"></span> Rott und Personen</h2>
					<span>Listen, Historie, Jubiläen</span>
				</div>
				<div class="schiebenscheeten-start-grid">
					<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl(($roles['can_view_all'] || $roles['is_rott_officer']) ? 'officer' : 'corporal'); ?>">
						<span class="fa fa-users" aria-hidden="true"></span>
						<strong><?php echo ($roles['can_view_all'] || $roles['is_rott_officer']) ? 'Offiziersansicht' : 'Rottansicht'; ?></strong>
						<small>Übersicht über Einschreiben, Schießen, Nachfeier und Ehrungen.</small>
						<em><?php echo $roles['can_view_all'] ? 'alle Rotts' : 'dein Rott'; ?></em>
					</a>
					<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('marchlist', $marchlistParams); ?>">
						<span class="fa fa-list" aria-hidden="true"></span>
						<strong>Ausmarschliste</strong>
						<small>Vergangene und aktuelle Ausmarschjahre ansehen.</small>
						<em><?php echo $eventYearLabel ?: 'Historie'; ?></em>
					</a>
					<?php if ($roles['can_edit_honors']) : ?>
						<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('corporal'); ?>">
							<span class="fa fa-star" aria-hidden="true"></span>
							<strong>Jubiläen</strong>
							<small>40, 50, 60, 70 Jahre und Ehrungen pflegen.</small>
							<em>bearbeiten</em>
						</a>
					<?php endif; ?>
					<?php if ($canRottpokal) : ?>
						<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('rottpokal'); ?>">
							<span class="fa fa-trophy" aria-hidden="true"></span>
							<strong>Rottpokal</strong>
							<small>Mannschaft, Schützen und Sperren ansehen.</small>
							<em><?php echo (int) $counts->rottpokal_entries; ?> erfasst</em>
						</a>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ($canShoot || $roles['can_capture_rottpokal']) : ?>
			<section class="schiebenscheeten-start-section">
				<div class="schiebenscheeten-panel-head">
					<h2><span class="fa fa-bullseye" aria-hidden="true"></span> Schießstand</h2>
					<span>Erfassung und Monitor</span>
				</div>
				<div class="schiebenscheeten-start-grid">
					<?php foreach ($data['shooting_competitions'] as $competition) : ?>
						<a class="schiebenscheeten-start-card is-primary" href="<?php echo $buildUrl('shooting', ['competition_code' => (string) $competition->code]); ?>">
							<span class="fa fa-bullseye" aria-hidden="true"></span>
							<strong><?php echo htmlspecialchars((string) ($competition->short_title ?: $competition->title), ENT_QUOTES, 'UTF-8'); ?></strong>
							<small>Schüsse und Umschießen erfassen.</small>
							<em><?php echo (int) $counts->shooting_entries; ?> Starter</em>
						</a>
					<?php endforeach; ?>
					<?php if ($roles['can_capture_rottpokal']) : ?>
						<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('rottpokal'); ?>">
							<span class="fa fa-trophy" aria-hidden="true"></span>
							<strong>Rottpokal-Schießen</strong>
							<small>5 Schüsse je Schütze erfassen und Mannschaftswertung führen.</small>
							<em>50 Meter</em>
						</a>
					<?php endif; ?>
					<?php if ($canShoot) : ?>
						<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('live', ['competition_code' => $primaryCompetitionCode, 'layout' => 'monitor']); ?>">
							<span class="fa fa-television" aria-hidden="true"></span>
							<strong>Schießstand-Monitor</strong>
							<small>16:9-Ansicht für den Monitor am Schießstand.</small>
							<em><?php echo htmlspecialchars($primaryCompetitionTitle, ENT_QUOTES, 'UTF-8'); ?></em>
						</a>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ($event || $roles['is_admin'] || $canShoot) : ?>
		<section class="schiebenscheeten-start-section">
			<div class="schiebenscheeten-panel-head">
				<h2><span class="fa fa-line-chart" aria-hidden="true"></span> Live und öffentlich</h2>
				<span>ohne Bearbeitung</span>
			</div>
			<div class="schiebenscheeten-start-grid">
				<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('live', ['competition_code' => $primaryCompetitionCode]); ?>">
					<span class="fa fa-line-chart" aria-hidden="true"></span>
					<strong>Live-Ergebnisse</strong>
					<small>Öffentliche Ergebnisansicht für Webseitenbesucher.</small>
					<em><?php echo $event && (int) $event->live_auto_refresh === 1 ? '10 Sekunden' : 'manuell'; ?></em>
				</a>
				<?php if ($roles['can_register'] || $roles['can_view_rott'] || $canRottWorkspace) : ?>
					<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('registrations'); ?>">
						<span class="fa fa-refresh" aria-hidden="true"></span>
						<strong>Aktueller Stand</strong>
						<small>Momentaufnahme neu laden, ohne automatische Aktualisierung.</small>
						<em>F5</em>
					</a>
				<?php endif; ?>
				<a class="schiebenscheeten-start-card" href="<?php echo $buildUrl('statistics'); ?>">
					<span class="fa fa-bar-chart" aria-hidden="true"></span>
					<strong>Statistik</strong>
					<small>Öffentliche Kennzahlen zu Ausmarsch, Rekruten, Jubiläen und Pokalen.</small>
					<em>ohne Personendaten</em>
				</a>
			</div>
		</section>
		<?php endif; ?>

		<?php if (!$roles['can_register'] && !$canRottWorkspace && !$canShoot && !$roles['can_capture_rottpokal'] && !$roles['can_print_rott']) : ?>
			<section class="schiebenscheeten-registration-empty">
				<span class="fa fa-lock" aria-hidden="true"></span>
				<h2>Keine interne Funktion hinterlegt</h2>
				<p>Dein Joomla-Benutzer ist angemeldet, hat aber noch keine Frontend-Funktion für diese Komponente.</p>
			</section>
		<?php endif; ?>
	</div>

	<form action="<?php echo Route::_('index.php?option=com_users&task=user.logout'); ?>" method="post" class="schiebenscheeten-start-logout">
		<button type="submit" class="btn btn-danger"><span class="fa fa-sign-out" aria-hidden="true"></span> Ausloggen</button>
		<?php echo HTMLHelper::_('form.token'); ?>
	</form>
</section>
<script>
document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('form[data-mode-switch]').forEach((form) => {
		form.addEventListener('submit', (event) => {
			const first = form.dataset.confirmFirst || '';
			const second = form.dataset.confirmSecond || '';

			if ((first && !window.confirm(first)) || (second && !window.confirm(second))) {
				event.preventDefault();
			}
		});
	});
});
</script>
