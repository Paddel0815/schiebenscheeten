<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\EligibilityService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\RankService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;

$data = $this->data;
$event = $data['event'];
$rott = $data['rott'];
$eligibility = new EligibilityService();
$tokenName = Session::getFormToken();
$eventYearLabel = $event ? (int) ($event->calendar_year ?: $event->event_year) : '';
$recruitYear = $eventYearLabel;
$isTestEvent = $event && (($event->operation_mode ?? '') === 'test');
$itemId = RouteService::itemId();
$itemIdQuery = RouteService::itemIdQuery($itemId);
$returnUrl = base64_encode(Uri::getInstance()->toString());
$searchEndpoint = RouteService::route('index.php?option=com_schiebenscheeten' . $itemIdQuery . '&task=registration.search&format=json&tmpl=component&q=', false);
$actionEndpoint = RouteService::route('index.php?option=com_schiebenscheeten' . $itemIdQuery . '&task=__TASK__', false);
$startUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=start' . $itemIdQuery);
$registrationsUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=registrations' . $itemIdQuery);
$rottTitle = $rott ? (string) $rott->title : Text::_('COM_SCHIEBENSCHEETEN_ERROR_NO_ROTT');
$rottStats = $data['rott_stats'] ?? ['rotts' => [], 'total' => 0, 'current' => null];
$currentRottStat = $rottStats['current'] ?? null;
$recruitLabel = static function ($count): string {
	$count = (int) $count;

	return $count === 1 ? '1 Rekrut' : $count . ' Rekruten';
};
$recruitShortLabel = static function ($count): string {
	$count = (int) $count;

	return $count === 1 ? '1 Rekrut' : $count . ' Rekr.';
};
$competitionPayload = [];
foreach ($data['competitions'] as $competition) {
	$competitionPayload[(string) $competition->code] = [
		'code' => (string) $competition->code,
		'title' => (string) $competition->title,
		'short_title' => (string) ($competition->short_title ?? $competition->title),
	];
}
$eventPayload = [
	'event_year' => $event ? (int) ($event->calendar_year ?: $event->event_year) : 0,
	'pfingstdienstag' => $event ? (string) ($event->pfingstdienstag ?? '') : '',
];
$statusOptions = [
	'B' => 'Bürgerschütze',
	'K' => 'Korporal',
	'O' => 'Offizier',
];
?>
<section class="schiebenscheeten-app schiebenscheeten-registration">
	<header class="schiebenscheeten-registration-hero">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow">Einschreiber-Arbeitsplatz</p>
			<h1><?php echo Text::_('COM_SCHIEBENSCHEETEN_REGISTER_TITLE'); ?></h1>
			<p>Schiebenscheeten <?php echo $eventYearLabel; ?> <?php echo $isTestEvent ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?></p>
		</div>
		<div class="schiebenscheeten-hero-stats schiebenscheeten-hero-stats--registration">
			<div class="schiebenscheeten-hero-current">
				<span>Dein Rott</span>
				<strong><?php echo htmlspecialchars($rottTitle, ENT_QUOTES, 'UTF-8'); ?></strong>
				<em><?php echo (int) ($currentRottStat['registrations'] ?? 0); ?> eingeschr. · <?php echo $recruitLabel($currentRottStat['recruits'] ?? 0); ?></em>
			</div>
			<div class="schiebenscheeten-hero-rotts" aria-label="Einschreibungen nach Rott">
				<?php foreach ($rottStats['rotts'] as $stat) : ?>
					<div class="schiebenscheeten-hero-rott<?php echo !empty($stat['is_current']) ? ' is-current' : ''; ?>">
						<span><?php echo htmlspecialchars((string) $stat['title'], ENT_QUOTES, 'UTF-8'); ?></span>
						<strong><?php echo (int) $stat['registrations']; ?></strong>
						<small><?php echo $recruitShortLabel($stat['recruits'] ?? 0); ?></small>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="schiebenscheeten-hero-total">
				<span>Gesamt</span>
				<strong><?php echo (int) ($rottStats['total'] ?? 0); ?></strong>
				<small><?php echo $recruitShortLabel($rottStats['recruits'] ?? 0); ?></small>
			</div>
		</div>
	</header>
	<?php if (!$event) : ?>
		<p><?php echo Text::_('COM_SCHIEBENSCHEETEN_ERROR_NO_ACTIVE_EVENT'); ?></p>
	<?php elseif (!$data['is_open']) : ?>
		<p class="alert alert-warning"><?php echo Text::_('COM_SCHIEBENSCHEETEN_ERROR_CLOSED_REGISTRATION'); ?></p>
	<?php else : ?>
		<div class="schiebenscheeten-registration-layout">
			<aside class="schiebenscheeten-registration-sidebar">
				<div class="schiebenscheeten-registration-card schiebenscheeten-registration-card--search">
					<div class="schiebenscheeten-registration-card__head">
						<div>
							<h2><?php echo Text::_('COM_SCHIEBENSCHEETEN_QUICK_SEARCH'); ?></h2>
							<p><?php echo Text::_('COM_SCHIEBENSCHEETEN_QUICK_SEARCH_HELP'); ?></p>
						</div>
						<div class="schiebenscheeten-registration-card__actions">
							<a class="btn btn-secondary" href="<?php echo $startUrl; ?>"><span class="fa fa-home" aria-hidden="true"></span> Startseite</a>
							<a class="btn btn-secondary" href="<?php echo $registrationsUrl; ?>"><span class="fa fa-list" aria-hidden="true"></span> Eingeschriebene ansehen</a>
						</div>
					</div>
					<form action="<?php echo Route::_('index.php'); ?>" method="get" class="schiebenscheeten-search">
					<input type="hidden" name="option" value="com_schiebenscheeten">
					<input type="hidden" name="view" value="registration">
					<?php if ($itemId > 0) : ?><input type="hidden" name="Itemid" value="<?php echo $itemId; ?>"><?php endif; ?>
					<label for="q"><?php echo Text::_('COM_SCHIEBENSCHEETEN_SEARCH'); ?></label>
					<input id="q" name="q" type="search" value="<?php echo htmlspecialchars($data['search'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo Text::_('COM_SCHIEBENSCHEETEN_SEARCH_HINT'); ?>" autocomplete="off" autofocus>
					<button type="submit" class="btn btn-primary"><span class="fa fa-search" aria-hidden="true"></span> Suchen</button>
					</form>
					<div id="schiebenscheeten-quick-results" class="schiebenscheeten-quick-results" aria-live="polite"></div>
				</div>
			</aside>
			<main class="schiebenscheeten-registration-main">
			<div id="schiebenscheeten-selected-card" class="schiebenscheeten-selected-card">
				<div class="schiebenscheeten-registration-empty">
					<span class="fa fa-user-plus" aria-hidden="true"></span>
					<h2>Keine Person ausgewählt</h2>
				</div>
			</div>

			<?php if ($data['search'] !== '' && !$data['participants']) : ?>
				<p><?php echo Text::_('COM_SCHIEBENSCHEETEN_NO_RESULTS'); ?></p>
			<?php endif; ?>

			<?php foreach ($data['participants'] as $participant) : ?>
				<?php
				$allowed = $eligibility->allowedCompetitions($participant, $event);
				$suggested = $eligibility->suggestCompetition($participant, $event);
				$isRegistered = !empty($participant->registration_id);
				$firstMarchedYear = (int) ($participant->marched_since_year ?: 0);
				$isRecruit = $firstMarchedYear === (int) $recruitYear;
				$missingCity = trim((string) $participant->city) === '';
				$missingBirth = empty($participant->birth_date) && empty($participant->birth_year);
				$missingFirstMarch = $firstMarchedYear <= 0;
				$currentCompetition = (string) ($participant->registered_competition_code ?: $suggested);
				$canViewDonation = !$isRegistered || !empty($participant->can_view_donation);
				if ($currentCompetition !== '' && !in_array($currentCompetition, $allowed, true)) {
					$allowed[] = $currentCompetition;
				}
				$task = $isRegistered ? 'registration.updateRegistration' : 'registration.checkIn';
				?>
				<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=' . $task . $itemIdQuery); ?>" method="post" class="schiebenscheeten-card schiebenscheeten-person-form" id="person-<?php echo (int) $participant->id; ?>">
					<div class="schiebenscheeten-person-head">
						<div>
							<span class="schiebenscheeten-person-head__label">Ausgewählte Person</span>
							<h2><?php echo htmlspecialchars($participant->firstname . ' ' . $participant->lastname, ENT_QUOTES, 'UTF-8'); ?></h2>
							<div class="schiebenscheeten-meta-row">
								<span><?php echo Text::_('COM_SCHIEBENSCHEETEN_CURRENT_ROTT'); ?>: <?php echo htmlspecialchars((string) ($participant->current_rott_title ?: '-'), ENT_QUOTES, 'UTF-8'); ?></span>
								<span><?php echo htmlspecialchars((string) ($participant->city ?: '-'), ENT_QUOTES, 'UTF-8'); ?></span>
								<span><?php echo htmlspecialchars(RankService::getRankLabel($participant, $event), ENT_QUOTES, 'UTF-8'); ?></span>
								<span>Ausmarschiert seit: <?php echo htmlspecialchars((string) ($firstMarchedYear ?: '-'), ENT_QUOTES, 'UTF-8'); ?></span>
								<?php if ((int) ($participant->marched_year_count ?? 0) > 0) : ?><span title="<?php echo htmlspecialchars((string) $participant->marched_years, ENT_QUOTES, 'UTF-8'); ?>"><?php echo (int) $participant->marched_year_count; ?> Ausmärsche</span><?php endif; ?>
								<?php if ($isRecruit) : ?><span class="schiebenscheeten-pill is-internal">Rekrut · 1. Jahr</span><?php endif; ?>
							</div>
						</div>
						<span class="schiebenscheeten-pill schiebenscheeten-competition-badge"><?php echo htmlspecialchars($data['competitions'][$currentCompetition]->short_title ?? $currentCompetition, ENT_QUOTES, 'UTF-8'); ?></span>
					</div>
					<?php if ($isRegistered) : ?>
						<p class="alert alert-warning"><?php echo Text::_('COM_SCHIEBENSCHEETEN_ALREADY_REGISTERED'); ?> <?php echo htmlspecialchars((string) $participant->registered_rott_title, ENT_QUOTES, 'UTF-8'); ?></p>
					<?php endif; ?>
					<input type="hidden" name="participant_id" value="<?php echo (int) $participant->id; ?>">
					<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">
					<div class="schiebenscheeten-form-section schiebenscheeten-form-section--accent">
						<h3>Einschreibung</h3>
					<div class="schiebenscheeten-money-grid">
						<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_COMPETITION'); ?>
							<select name="competition_code" required>
								<?php foreach ($allowed as $code) : ?>
									<option value="<?php echo htmlspecialchars($code, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $code === $currentCompetition ? 'selected' : ''; ?>>
										<?php echo htmlspecialchars($data['competitions'][$code]->title ?? $code, ENT_QUOTES, 'UTF-8'); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</label>
					<div class="schiebenscheeten-fixed-fee"><span><?php echo Text::_('COM_SCHIEBENSCHEETEN_MAIN_FEE'); ?></span><strong><?php echo htmlspecialchars((string) $event->main_fee, ENT_QUOTES, 'UTF-8'); ?> €</strong></div>
					<?php if ($canViewDonation) : ?>
						<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_DONATION'); ?><input type="number" step="0.01" name="donation_amount" value="<?php echo htmlspecialchars((string) ($participant->registered_donation_amount ?? 0), ENT_QUOTES, 'UTF-8'); ?>"></label>
					<?php else : ?>
						<div class="schiebenscheeten-fixed-fee schiebenscheeten-fixed-fee--muted"><span><?php echo Text::_('COM_SCHIEBENSCHEETEN_DONATION'); ?></span><strong>nicht sichtbar</strong></div>
					<?php endif; ?>
					</div>
					<div class="schiebenscheeten-form-actions">
					<button type="submit" class="btn btn-success">
						<span class="fa fa-check" aria-hidden="true"></span>
						<?php echo Text::_($isRegistered ? 'COM_SCHIEBENSCHEETEN_CORRECT' : 'COM_SCHIEBENSCHEETEN_REGISTER'); ?>
					</button>
					</div>
					</div>
					<div class="schiebenscheeten-form-section">
						<h3>Pflichtdaten</h3>
						<?php if ($missingCity || $missingBirth || $missingFirstMarch) : ?>
							<div class="schiebenscheeten-field-warnings">
								<?php if ($missingCity) : ?><span data-missing-warning="city">Wohnort bisher nicht eingetragen.</span><?php endif; ?>
								<?php if ($missingBirth) : ?><span data-missing-warning="birth">Geburtsdatum/Jahrgang bisher nicht eingetragen.</span><?php endif; ?>
								<?php if ($missingFirstMarch) : ?><span data-missing-warning="march">Erster Ausmarsch bisher nicht eingetragen.</span><?php endif; ?>
							</div>
						<?php endif; ?>
					<div class="schiebenscheeten-required-grid">
						<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIRSTNAME'); ?><input name="firstname" required value="<?php echo htmlspecialchars((string) $participant->firstname, ENT_QUOTES, 'UTF-8'); ?>"></label>
						<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_LASTNAME'); ?><input name="lastname" required value="<?php echo htmlspecialchars((string) $participant->lastname, ENT_QUOTES, 'UTF-8'); ?>"></label>
						<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_CITY'); ?><input name="city" value="<?php echo htmlspecialchars((string) $participant->city, ENT_QUOTES, 'UTF-8'); ?>"></label>
						<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_DATE'); ?><input name="birth_date" type="date" value="<?php echo htmlspecialchars((string) $participant->birth_date, ENT_QUOTES, 'UTF-8'); ?>"></label>
						<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_YEAR'); ?><input name="birth_year" type="number" value="<?php echo htmlspecialchars((string) $participant->birth_year, ENT_QUOTES, 'UTF-8'); ?>"></label>
						<label>Ausmarschiert seit<input name="marched_since_year" type="number" value="<?php echo htmlspecialchars((string) ($participant->marched_since_year ?? ''), ENT_QUOTES, 'UTF-8'); ?>"></label>
					</div>
					</div>
					<div class="schiebenscheeten-form-section schiebenscheeten-form-section--muted">
						<h3><?php echo Text::_('COM_SCHIEBENSCHEETEN_DETAILS'); ?></h3>
						<label>Stand
							<input type="text" value="<?php echo htmlspecialchars(RankService::getRankLabel($participant, $event), ENT_QUOTES, 'UTF-8'); ?>" disabled>
							<input type="hidden" name="status_code" value="<?php echo htmlspecialchars((string) ($participant->status_code ?? 'B'), ENT_QUOTES, 'UTF-8'); ?>">
						</label>
						<input type="hidden" name="household_confirmed" value="0">
						<label class="schiebenscheeten-checkbox"><input type="checkbox" name="household_confirmed" value="1" <?php echo !empty($participant->household_confirmed) ? 'checked' : ''; ?>> <?php echo Text::_('COM_SCHIEBENSCHEETEN_HOUSEHOLD_CONFIRMED'); ?></label>
						<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_PHONE'); ?><input name="phone" value="<?php echo htmlspecialchars((string) $participant->phone, ENT_QUOTES, 'UTF-8'); ?>"></label>
						<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_EMAIL'); ?><input name="email" type="email" value="<?php echo htmlspecialchars((string) $participant->email, ENT_QUOTES, 'UTF-8'); ?>"></label>
						<label>Königsjahr<input name="king_year" type="number" value="<?php echo htmlspecialchars((string) $participant->king_year, ENT_QUOTES, 'UTF-8'); ?>"></label>
						<input type="hidden" name="is_former_king" value="0">
						<label class="schiebenscheeten-checkbox"><input type="checkbox" name="is_former_king" value="1" <?php echo !empty($participant->is_former_king) ? 'checked' : ''; ?>> Ehemaliger König</label>
						<label>Notiz<textarea name="notes" rows="2"><?php echo htmlspecialchars((string) ($participant->registered_notes ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea></label>
						<label>Personen-Notiz<textarea name="participant_notes" rows="2"><?php echo htmlspecialchars((string) $participant->notes, ENT_QUOTES, 'UTF-8'); ?></textarea></label>
					</div>
					<?php echo HTMLHelper::_('form.token'); ?>
				</form>
			<?php endforeach; ?>

			<button type="button" id="btn-toggle-rekrut" class="btn btn-outline-secondary" style="width: 100%; margin: 1rem 0; border: 2px dashed #aaa; padding: 1rem; font-weight: bold; background: transparent; color: #555;">
				<span class="fa fa-user-plus" aria-hidden="true"></span> Neuen Rekruten erfassen
			</button>

			<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=registration.checkIn' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-card schiebenscheeten-new-person" id="form-rekrut" style="display: none;">
			<h2><span class="fa fa-user-plus" aria-hidden="true"></span> Rekrut</h2>
			<div class="schiebenscheeten-required-grid">
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIRSTNAME'); ?><input name="firstname" required></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_LASTNAME'); ?><input name="lastname" required></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_CITY'); ?><input name="city" required value="Harpstedt"></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_DATE'); ?><input name="birth_date" type="date" required></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_YEAR'); ?><input name="birth_year" type="number" required></label>
				<label>Ausmarschiert seit<input name="marched_since_year" type="number" required></label>
			</div>
			<div class="schiebenscheeten-money-grid">
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_COMPETITION'); ?>
					<select name="competition_code" required>
						<?php foreach ($data['competitions'] as $competition) : ?>
							<option value="<?php echo htmlspecialchars($competition->code, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($competition->title, ENT_QUOTES, 'UTF-8'); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<div class="schiebenscheeten-fixed-fee"><span><?php echo Text::_('COM_SCHIEBENSCHEETEN_MAIN_FEE'); ?></span><strong><?php echo htmlspecialchars((string) $event->main_fee, ENT_QUOTES, 'UTF-8'); ?> €</strong></div>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_DONATION'); ?><input type="number" step="0.01" name="donation_amount" value="0"></label>
			</div>
			<div class="schiebenscheeten-form-section schiebenscheeten-form-section--muted">
				<h3><?php echo Text::_('COM_SCHIEBENSCHEETEN_DETAILS'); ?></h3>
				<label>Stand
					<input type="text" value="Bürgerschütze" disabled>
					<input type="hidden" name="status_code" value="B">
				</label>
				<label class="schiebenscheeten-checkbox"><input type="checkbox" name="household_confirmed" value="1"> <?php echo Text::_('COM_SCHIEBENSCHEETEN_HOUSEHOLD_CONFIRMED'); ?></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_PHONE'); ?><input name="phone"></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_EMAIL'); ?><input name="email" type="email"></label>
			</div>
			<button type="submit" class="btn btn-success"><span class="fa fa-user-plus" aria-hidden="true"></span> <?php echo Text::_('COM_SCHIEBENSCHEETEN_REGISTER'); ?></button>
			<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">
			<?php echo HTMLHelper::_('form.token'); ?>
			</form>
			</main>
		</div>
		<div class="schiebenscheeten-modal" id="schiebenscheeten-green-ribbon-modal" role="dialog" aria-modal="true" aria-labelledby="schiebenscheeten-green-ribbon-title" hidden>
			<div class="schiebenscheeten-modal__panel schiebenscheeten-green-ribbon-modal">
				<button type="button" class="schiebenscheeten-modal__close" data-green-ribbon-cancel aria-label="Hinweis schließen"><span class="fa fa-times" aria-hidden="true"></span></button>
				<div class="schiebenscheeten-green-ribbon-modal__icon"><span class="fa fa-exclamation-circle" aria-hidden="true"></span></div>
				<div>
					<h2 id="schiebenscheeten-green-ribbon-title">Grünes Bändchen</h2>
					<p>Dieser Rekrut ist am Pfingstdienstag unter 18 Jahre. Grünes Bändchen ausgeben.</p>
				</div>
				<div class="schiebenscheeten-modal__actions">
					<button type="button" class="btn btn-secondary" data-green-ribbon-cancel>Zurück</button>
					<button type="button" class="btn btn-success" data-green-ribbon-confirm><span class="fa fa-check" aria-hidden="true"></span> Verstanden, einschreiben</button>
				</div>
			</div>
		</div>
	<?php endif; ?>
</section>
<script>
document.addEventListener('DOMContentLoaded', () => {
	const input = document.getElementById('q');
	const box = document.getElementById('schiebenscheeten-quick-results');
	const selected = document.getElementById('schiebenscheeten-selected-card');
	const greenRibbonModal = document.getElementById('schiebenscheeten-green-ribbon-modal');
	const tokenName = <?php echo json_encode($tokenName); ?>;
	const mainFee = <?php echo json_encode((string) ($event->main_fee ?? '0.00')); ?>;
	const actionEndpoint = <?php echo json_encode($actionEndpoint); ?>;
	const returnUrl = <?php echo json_encode($returnUrl); ?>;
	const competitionCatalog = <?php echo json_encode($competitionPayload, JSON_UNESCAPED_UNICODE); ?>;
	const eventData = <?php echo json_encode($eventPayload, JSON_UNESCAPED_UNICODE); ?>;
	const statusOptions = <?php echo json_encode($statusOptions, JSON_UNESCAPED_UNICODE); ?>;
	if (!input || !box || !selected) {
		return;
	}
	let controller = null;
	let timer = null;
	let pendingGreenRibbonForm = null;
	const endpoint = <?php echo json_encode($searchEndpoint); ?>;
	const render = (items) => {
		if (!items.length) {
			box.innerHTML = '<div class="schiebenscheeten-quick-empty">Keine Treffer</div>';
			return;
		}
		box.innerHTML = items.map((item) => {
			const recruit = item.is_recruit
				? '<span class="schiebenscheeten-pill is-internal">Rekrut · 1. Jahr</span>'
				: '';
			const status = item.registered
				? `<span class="schiebenscheeten-pill is-warning">Schon in ${item.registered_rott}</span>`
				: `<span class="schiebenscheeten-pill">${item.suggested_title}</span>`;
			return `<button type="button" class="schiebenscheeten-quick-item" data-person-id="${item.id}">
				<strong>${escapeHtml(item.name)}</strong>
				<span>${escapeHtml(item.city || '-')} · ${escapeHtml(item.current_rott || '-')} · seit ${escapeHtml(item.marched_since_year || '-')}</span>
				<span class="schiebenscheeten-result-pills">${status}${recruit}</span>
			</button>`;
		}).join('');
		box.querySelectorAll('[data-person-id]').forEach((button) => {
			const item = items.find((entry) => String(entry.id) === button.dataset.personId);
			button.addEventListener('click', () => selectItem(item));
		});
	};
	const escapeHtml = (value) => String(value || '').replace(/[&<>"']/g, (char) => ({
		'&': '&amp;',
		'<': '&lt;',
		'>': '&gt;',
		'"': '&quot;',
		"'": '&#039;'
	}[char]));
	const isHarpstedt = (city) => String(city || '').trim().toLowerCase() === 'harpstedt';
	const ageAtEvent = (form) => {
		const birthDate = form.querySelector('[name="birth_date"]')?.value || '';
		const birthYear = form.querySelector('[name="birth_year"]')?.value || '';

		if (birthDate.match(/^\d{4}-\d{2}-\d{2}$/)) {
			if (eventData.pfingstdienstag) {
				const birth = new Date(`${birthDate}T00:00:00`);
				const eventDate = new Date(`${eventData.pfingstdienstag}T00:00:00`);
				let age = eventDate.getFullYear() - birth.getFullYear();
				const beforeBirthday = eventDate.getMonth() < birth.getMonth()
					|| (eventDate.getMonth() === birth.getMonth() && eventDate.getDate() < birth.getDate());

				return beforeBirthday ? age - 1 : age;
			}

			return eventData.event_year ? eventData.event_year - Number(birthDate.slice(0, 4)) : null;
		}

		if (birthYear.match(/^\d{4}$/) && eventData.event_year) {
			return eventData.event_year - Number(birthYear);
		}

		return null;
	};
	const ageFromBirthDateAtEvent = (form) => {
		const birthDate = form.querySelector('[name="birth_date"]')?.value || '';

		if (!birthDate.match(/^\d{4}-\d{2}-\d{2}$/) || !eventData.pfingstdienstag) {
			return null;
		}

		const birth = new Date(`${birthDate}T00:00:00`);
		const eventDate = new Date(`${eventData.pfingstdienstag}T00:00:00`);
		let age = eventDate.getFullYear() - birth.getFullYear();
		const beforeBirthday = eventDate.getMonth() < birth.getMonth()
			|| (eventDate.getMonth() === birth.getMonth() && eventDate.getDate() < birth.getDate());

		return beforeBirthday ? age - 1 : age;
	};
	const isGreenRibbonRequired = (form) => {
		const marchedSinceYear = parseInt(form.querySelector('[name="marched_since_year"]')?.value || '0', 10);
		const eventYear = Number(eventData.event_year || 0);
		const age = ageFromBirthDateAtEvent(form);

		return form.classList.contains('schiebenscheeten-new-person')
			&& eventYear > 0
			&& marchedSinceYear === eventYear
			&& age !== null
			&& age < 18;
	};
	const openGreenRibbonModal = (form) => {
		if (!greenRibbonModal) {
			return false;
		}

		pendingGreenRibbonForm = form;
		greenRibbonModal.hidden = false;
		greenRibbonModal.querySelector('[data-green-ribbon-confirm]')?.focus();

		return true;
	};
	const closeGreenRibbonModal = () => {
		if (greenRibbonModal) {
			greenRibbonModal.hidden = true;
		}

		pendingGreenRibbonForm = null;
	};
	const allowedCompetitionCodes = (form) => {
		const city = form.querySelector('[name="city"]')?.value || '';
		const formerKing = Boolean(form.querySelector('input[type="checkbox"][name="is_former_king"]')?.checked);
		const age = ageAtEvent(form);
		const inHarpstedt = isHarpstedt(city);

		if (formerKing) {
			return ['1'];
		}

		if (String(city).trim() === '') {
			if (age !== null && age >= 17 && age < 21) {
				return ['3'];
			}

			return ['2', '3'];
		}

		if (inHarpstedt && age !== null && age >= 17 && age < 21) {
			return ['4'];
		}

		if (!inHarpstedt && (age === null || age >= 17)) {
			return ['3'];
		}

		if (inHarpstedt && (age === null || age >= 21)) {
			return ['2'];
		}

		return [];
	};
	const updateMissingWarnings = (form) => {
		const cityWarning = form.querySelector('[data-missing-warning="city"]');
		const birthWarning = form.querySelector('[data-missing-warning="birth"]');
		const city = form.querySelector('[name="city"]')?.value || '';
		const birthDate = form.querySelector('[name="birth_date"]')?.value || '';
		const birthYear = form.querySelector('[name="birth_year"]')?.value || '';

		if (cityWarning) {
			cityWarning.hidden = String(city).trim() !== '';
		}

		if (birthWarning) {
			birthWarning.hidden = birthDate !== '' || birthYear !== '';
		}
	};
	const refreshCompetitionSelect = (form) => {
		const select = form.querySelector('select[name="competition_code"]');

		if (!select) {
			return;
		}

		const previous = select.value;
		const allowed = allowedCompetitionCodes(form).filter((code) => competitionCatalog[code]);
		const next = allowed.includes(previous) ? previous : (allowed[0] || '');

		select.innerHTML = allowed.length
			? allowed.map((code) => `<option value="${escapeHtml(code)}">${escapeHtml(competitionCatalog[code].title)}</option>`).join('')
			: '<option value="">Keine gültige Auswahl</option>';
		select.value = next;

		const badge = form.querySelector('.schiebenscheeten-competition-badge');
		if (badge) {
			badge.textContent = next
				? (competitionCatalog[next].short_title || competitionCatalog[next].title || next)
				: 'Keine Auswahl';
		}
	};
	const bindCompetitionRefresh = (rootNode) => {
		rootNode.querySelectorAll('form.schiebenscheeten-person-form, form.schiebenscheeten-new-person').forEach((form) => {
			if (form.dataset.competitionRefreshBound === '1') {
				return;
			}

			form.dataset.competitionRefreshBound = '1';
			if (form.classList.contains('schiebenscheeten-new-person') && form.dataset.greenRibbonSubmitBound !== '1') {
				form.dataset.greenRibbonSubmitBound = '1';
				form.addEventListener('submit', (event) => {
					if (form.dataset.greenRibbonConfirmed === '1' || !isGreenRibbonRequired(form)) {
						return;
					}

					event.preventDefault();

					if (!openGreenRibbonModal(form)) {
						form.dataset.greenRibbonConfirmed = '1';
						if (typeof form.requestSubmit === 'function') {
							form.requestSubmit();
						} else {
							form.submit();
						}
					}
				});
			}
			const birthDateField = form.querySelector('[name="birth_date"]');
			const birthYearField = form.querySelector('[name="birth_year"]');

			if (birthDateField && birthYearField) {
				birthDateField.addEventListener('input', () => {
					const match = birthDateField.value.match(/^(\d{4})-\d{2}-\d{2}$/);

					if (match) {
						birthYearField.value = match[1];
					}
				});
				birthDateField.addEventListener('change', () => {
					const match = birthDateField.value.match(/^(\d{4})-\d{2}-\d{2}$/);

					if (match) {
						birthYearField.value = match[1];
					}
				});
			}

			['city', 'birth_date', 'birth_year', 'marched_since_year', 'is_former_king'].forEach((name) => {
				const field = name === 'is_former_king'
					? form.querySelector('input[type="checkbox"][name="is_former_king"]')
					: form.querySelector(`[name="${name}"]`);

				if (field) {
					field.addEventListener('input', () => {
						updateMissingWarnings(form);
						refreshCompetitionSelect(form);
					});
					field.addEventListener('change', () => {
						updateMissingWarnings(form);
						refreshCompetitionSelect(form);
					});
				}
			});
			updateMissingWarnings(form);
			refreshCompetitionSelect(form);
		});
	};
	if (greenRibbonModal) {
		greenRibbonModal.querySelectorAll('[data-green-ribbon-cancel]').forEach((button) => {
			button.addEventListener('click', closeGreenRibbonModal);
		});
		greenRibbonModal.querySelector('[data-green-ribbon-confirm]')?.addEventListener('click', () => {
			const form = pendingGreenRibbonForm;

			if (!form) {
				closeGreenRibbonModal();
				return;
			}

			form.dataset.greenRibbonConfirmed = '1';
			closeGreenRibbonModal();
			if (typeof form.requestSubmit === 'function') {
				form.requestSubmit();
			} else {
				form.submit();
			}
		});
		greenRibbonModal.addEventListener('click', (event) => {
			if (event.target === greenRibbonModal) {
				closeGreenRibbonModal();
			}
		});
		document.addEventListener('keydown', (event) => {
			if (event.key === 'Escape' && !greenRibbonModal.hidden) {
				closeGreenRibbonModal();
			}
		});
	}
	const search = () => {
		const value = input.value.trim();
		if (value.length < 2) {
			box.innerHTML = '';
			return;
		}
		if (controller) {
			controller.abort();
		}
		controller = new AbortController();
		box.innerHTML = '<div class="schiebenscheeten-quick-empty">Suche...</div>';
		fetch(endpoint + encodeURIComponent(value), {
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
			.then((payload) => {
				render(payload.items || []);
			})
			.catch((error) => {
				if (error.name !== 'AbortError') {
					box.innerHTML = `<div class="schiebenscheeten-quick-empty">Suche nicht verfügbar: ${escapeHtml(error.message)}</div>`;
				}
			});
	};
	input.addEventListener('input', () => {
		window.clearTimeout(timer);
		timer = window.setTimeout(search, 120);
	});
	input.addEventListener('keydown', (event) => {
		if (event.key === 'Enter' && box.querySelector('button')) {
			event.preventDefault();
			box.querySelector('button').click();
		}
	});
	box.addEventListener('wheel', (event) => {
		if (box.scrollHeight <= box.clientHeight) {
			return;
		}

		const atTop = box.scrollTop <= 0 && event.deltaY < 0;
		const atBottom = box.scrollTop + box.clientHeight >= box.scrollHeight - 1 && event.deltaY > 0;

		if (!atTop && !atBottom) {
			event.preventDefault();
			box.scrollTop += event.deltaY;
		}
	}, { passive: false });
	const competitionOptions = (item) => (item.allowed_competitions || []).map((competition) => {
		const selectedAttr = competition.code === item.registered_competition_code ? ' selected' : '';
		return `<option value="${escapeHtml(competition.code)}"${selectedAttr}>${escapeHtml(competition.title)}</option>`;
	}).join('');
	const statusSelectOptions = (value) => Object.entries(statusOptions).map(([code, label]) => {
		const selectedAttr = code === (value || 'B') ? ' selected' : '';
		return `<option value="${escapeHtml(code)}"${selectedAttr}>${escapeHtml(label)}</option>`;
	}).join('');
	const selectItem = (item) => {
		if (!item) {
			return;
		}

		const btnToggle = document.getElementById('btn-toggle-rekrut');
		const formRekrut = document.getElementById('form-rekrut');
		if (btnToggle && formRekrut) {
			btnToggle.style.display = 'block';
			formRekrut.style.display = 'none';
		}

		const task = item.registered ? 'registration.updateRegistration' : 'registration.checkIn';
		const buttonText = item.registered
			? <?php echo json_encode(Text::_('COM_SCHIEBENSCHEETEN_CORRECT')); ?>
			: <?php echo json_encode(Text::_('COM_SCHIEBENSCHEETEN_REGISTER')); ?>;
		const warning = item.registered
			? `<p class="alert alert-warning"><?php echo Text::_('COM_SCHIEBENSCHEETEN_ALREADY_REGISTERED'); ?> ${escapeHtml(item.registered_rott)}</p>`
			: '';
		const recruit = item.is_recruit
			? '<span class="schiebenscheeten-pill is-internal">Rekrut · 1. Jahr</span>'
			: '';
		const fieldWarnings = [
			String(item.city || '').trim() === '' ? '<span data-missing-warning="city">Wohnort bisher nicht eingetragen.</span>' : '',
			!item.birth_date && !item.birth_year ? '<span data-missing-warning="birth">Geburtsdatum/Jahrgang bisher nicht eingetragen.</span>' : '',
			parseInt(item.marched_since_year || '0', 10) <= 0 ? '<span data-missing-warning="march">Erster Ausmarsch bisher nicht eingetragen.</span>' : ''
		].filter(Boolean);
		const donationField = (!item.registered || item.can_view_donation)
			? `<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_DONATION'); ?><input type="number" step="0.01" name="donation_amount" value="${escapeHtml(item.registered_donation_amount || '0')}"></label>`
			: `<div class="schiebenscheeten-fixed-fee schiebenscheeten-fixed-fee--muted"><span><?php echo Text::_('COM_SCHIEBENSCHEETEN_DONATION'); ?></span><strong>nicht sichtbar</strong></div>`;
		selected.innerHTML = `<form action="${actionEndpoint.replace('__TASK__', task)}" method="post" class="schiebenscheeten-card schiebenscheeten-card--active schiebenscheeten-person-form">
			<div class="schiebenscheeten-person-head">
				<div>
					<span class="schiebenscheeten-person-head__label">Ausgewählte Person</span>
					<h2>${escapeHtml(item.name)}</h2>
					<div class="schiebenscheeten-meta-row">
				<span><?php echo Text::_('COM_SCHIEBENSCHEETEN_CURRENT_ROTT'); ?>: ${escapeHtml(item.current_rott || '-')}</span>
				<span>${escapeHtml(item.city || '-')}</span>
				<span>Ausmarschiert seit: ${escapeHtml(item.marched_since_year || '-')}</span>
				${item.marched_year_count ? `<span title="${escapeHtml(item.marched_years || '')}">${escapeHtml(item.marched_year_count)} Ausmärsche</span>` : ''}
				${recruit}
					</div>
				</div>
				<span class="schiebenscheeten-pill schiebenscheeten-competition-badge">${escapeHtml(item.suggested_title || '')}</span>
			</div>
			${warning}
			<input type="hidden" name="participant_id" value="${item.id}">
			<input type="hidden" name="return" value="${escapeHtml(returnUrl)}">
			<div class="schiebenscheeten-form-section schiebenscheeten-form-section--accent">
				<h3>Einschreibung</h3>
			<div class="schiebenscheeten-money-grid">
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_COMPETITION'); ?><select name="competition_code" required>${competitionOptions(item)}</select></label>
				<div class="schiebenscheeten-fixed-fee"><span><?php echo Text::_('COM_SCHIEBENSCHEETEN_MAIN_FEE'); ?></span><strong>${escapeHtml(mainFee)} €</strong></div>
				${donationField}
			</div>
			<div class="schiebenscheeten-form-actions">
				<button type="submit" class="btn btn-success"><span class="fa fa-check" aria-hidden="true"></span> ${buttonText}</button>
			</div>
			</div>
			<div class="schiebenscheeten-form-section">
				<h3>Pflichtdaten</h3>
				${fieldWarnings.length ? `<div class="schiebenscheeten-field-warnings">${fieldWarnings.join('')}</div>` : ''}
			<div class="schiebenscheeten-required-grid">
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIRSTNAME'); ?><input name="firstname" required value="${escapeHtml(item.firstname)}"></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_LASTNAME'); ?><input name="lastname" required value="${escapeHtml(item.lastname)}"></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_CITY'); ?><input name="city" value="${escapeHtml(item.city || '')}"></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_DATE'); ?><input name="birth_date" type="date" value="${escapeHtml(item.birth_date || '')}"></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_YEAR'); ?><input name="birth_year" type="number" value="${escapeHtml(item.birth_year || '')}"></label>
				<label>Ausmarschiert seit<input name="marched_since_year" type="number" value="${escapeHtml(item.marched_since_year || '')}"></label>
			</div>
			</div>
			<div class="schiebenscheeten-form-section schiebenscheeten-form-section--muted">
				<h3><?php echo Text::_('COM_SCHIEBENSCHEETEN_DETAILS'); ?></h3>
				<label>Stand
					<input type="text" value="${escapeHtml(item.rank_label || 'Bürgerschütze')}" disabled>
					<input type="hidden" name="status_code" value="${escapeHtml(item.status_code || 'B')}">
				</label>
				<input type="hidden" name="household_confirmed" value="0">
				<label class="schiebenscheeten-checkbox"><input type="checkbox" name="household_confirmed" value="1"${item.household_confirmed ? ' checked' : ''}> <?php echo Text::_('COM_SCHIEBENSCHEETEN_HOUSEHOLD_CONFIRMED'); ?></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_PHONE'); ?><input name="phone" value="${escapeHtml(item.phone || '')}"></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_EMAIL'); ?><input name="email" type="email" value="${escapeHtml(item.email || '')}"></label>
				<label>Königsjahr<input name="king_year" type="number" value="${escapeHtml(item.king_year || '')}"></label>
				<input type="hidden" name="is_former_king" value="0">
				<label class="schiebenscheeten-checkbox"><input type="checkbox" name="is_former_king" value="1"${item.is_former_king ? ' checked' : ''}> Ehemaliger König</label>
				<label>Notiz<textarea name="notes" rows="2">${escapeHtml(item.registered_notes || '')}</textarea></label>
				<label>Personen-Notiz<textarea name="participant_notes" rows="2">${escapeHtml(item.participant_notes || '')}</textarea></label>
			</div>
			<input type="hidden" name="${tokenName}" value="1">
		</form>`;
		bindCompetitionRefresh(selected);
		(selected.querySelector('input[name="donation_amount"]') || selected.querySelector('select[name="competition_code"]'))?.focus();
	};
	bindCompetitionRefresh(document);
	search();

	const btnToggleRekrut = document.getElementById('btn-toggle-rekrut');
	const formRekrut = document.getElementById('form-rekrut');
	if (btnToggleRekrut && formRekrut) {
		btnToggleRekrut.addEventListener('click', () => {
			btnToggleRekrut.style.display = 'none';
			formRekrut.style.display = 'block';
			formRekrut.scrollIntoView({ behavior: 'smooth', block: 'start' });
		});
	}

	// Zeige das Formular sofort an, wenn wir nach einem Fehler (z.B. Validierung) zurückkehren
	<?php if (!empty($data['participants'])) : ?>
		if (btnToggleRekrut && formRekrut && formRekrut.querySelector('.schiebenscheeten-field-warnings')) {
			btnToggleRekrut.style.display = 'none';
			formRekrut.style.display = 'block';
		}
	<?php endif; ?>

	document.addEventListener('submit', (event) => {
		const form = event.target;
		if (form.dataset.isSubmitting) {
			event.preventDefault();
			return;
		}
		if (event.defaultPrevented) {
			return;
		}
		form.dataset.isSubmitting = '1';
		const btn = form.querySelector('button[type="submit"]');
		if (btn) {
			btn.style.pointerEvents = 'none';
			btn.style.opacity = '0.7';
			const icon = btn.querySelector('.fa-check, .fa-user-plus');
			if (icon) {
				icon.className = 'fa fa-spinner fa-spin';
			}
		}
	});
});
</script>
