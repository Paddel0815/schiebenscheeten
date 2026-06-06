<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\DateTimeService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;
use Harpstedt\Component\Schiebenscheeten\Site\Service\RankService;

$data = $this->data;
$event = $data['event'];
$item = $data['item'];
$competitions = $data['competitions'];
$allowed = $data['allowed_competitions'];
$canViewDonation = !empty($data['can_view_donation']);
$tokenName = Session::getFormToken();
$itemId = RouteService::itemId();
$itemIdQuery = RouteService::itemIdQuery($itemId);
$returnUrl = base64_encode(Uri::getInstance()->toString());
$backUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=registrations&rott_id=' . (int) $item->rott_id . $itemIdQuery);
$startUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=start' . $itemIdQuery);
$eventYearLabel = (int) ($event->calendar_year ?: $event->event_year);
$isTestEvent = ($event->operation_mode ?? '') === 'test';
$missingCity = trim((string) $item->city) === '';
$missingBirth = empty($item->birth_date) && empty($item->birth_year);
$competitionPayload = [];
foreach ($competitions as $competition) {
	$competitionPayload[(string) $competition->code] = [
		'code' => (string) $competition->code,
		'title' => (string) $competition->title,
		'short_title' => (string) ($competition->short_title ?? $competition->title),
	];
}
$eventPayload = [
	'event_year' => (int) $event->event_year,
	'pfingstdienstag' => (string) ($event->pfingstdienstag ?? ''),
];
?>
<section class="schiebenscheeten-app schiebenscheeten-registration">
	<header class="schiebenscheeten-registration-hero">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow">Einschreibung korrigieren</p>
			<h1><?php echo htmlspecialchars(trim($item->firstname . ' ' . $item->lastname), ENT_QUOTES, 'UTF-8'); ?></h1>
			<p><?php echo htmlspecialchars((string) $item->rott_title, ENT_QUOTES, 'UTF-8'); ?> · Schiebenscheeten <?php echo $eventYearLabel; ?> <?php echo $isTestEvent ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?></p>
		</div>
		<div class="schiebenscheeten-rott-context">
			<span>Wettbewerb</span>
			<strong class="schiebenscheeten-competition-badge"><?php echo htmlspecialchars((string) ($item->competition_short_title ?: $item->competition_title ?: $item->competition_code), ENT_QUOTES, 'UTF-8'); ?></strong>
		</div>
	</header>

	<div class="schiebenscheeten-registration-toolbar">
		<a class="btn btn-secondary" href="<?php echo $startUrl; ?>"><span class="fa fa-home" aria-hidden="true"></span> Startseite</a>
		<a class="btn btn-secondary" href="<?php echo $backUrl; ?>"><span class="fa fa-arrow-left" aria-hidden="true"></span> Zur Rottliste</a>
		<a class="btn btn-secondary" href="<?php echo RouteService::participantEdit((int) $item->participant_id); ?>"><span class="fa fa-id-card-o" aria-hidden="true"></span> Personenakte</a>
		<a class="btn btn-primary" href="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&view=registration' . $itemIdQuery); ?>"><span class="fa fa-pencil" aria-hidden="true"></span> Einschreiben</a>
	</div>

	<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=registration.updateRegistration' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-card schiebenscheeten-person-form schiebenscheeten-registration-edit-form">
		<div class="schiebenscheeten-person-head">
			<div>
				<span class="schiebenscheeten-person-head__label">Person und Einschreibung</span>
				<h2><?php echo htmlspecialchars(trim($item->firstname . ' ' . $item->lastname), ENT_QUOTES, 'UTF-8'); ?></h2>
				<div class="schiebenscheeten-meta-row">
					<span><?php echo Text::_('COM_SCHIEBENSCHEETEN_CURRENT_ROTT'); ?>: <?php echo htmlspecialchars((string) ($item->current_rott_title ?: '-'), ENT_QUOTES, 'UTF-8'); ?></span>
					<span><?php echo htmlspecialchars((string) ($item->city ?: '-'), ENT_QUOTES, 'UTF-8'); ?></span>
					<span><?php echo htmlspecialchars(RankService::getRankLabel($item, $event), ENT_QUOTES, 'UTF-8'); ?></span>
					<span>Ausmarschiert seit: <?php echo htmlspecialchars((string) ($item->marched_since_year ?: '-'), ENT_QUOTES, 'UTF-8'); ?></span>
					<?php if ((int) ($item->marched_year_count ?? 0) > 0) : ?><span title="<?php echo htmlspecialchars((string) $item->marched_years, ENT_QUOTES, 'UTF-8'); ?>"><?php echo (int) $item->marched_year_count; ?> Ausmärsche</span><?php endif; ?>
					<span>Erfasst: <?php echo DateTimeService::format($item->checked_in_at, 'd.m.Y H:i'); ?></span>
				</div>
			</div>
			<span class="schiebenscheeten-pill schiebenscheeten-competition-badge"><?php echo htmlspecialchars((string) ($item->competition_short_title ?: $item->competition_title ?: $item->competition_code), ENT_QUOTES, 'UTF-8'); ?></span>
		</div>

		<input type="hidden" name="participant_id" value="<?php echo (int) $item->participant_id; ?>">
		<input type="hidden" name="registration_id" value="<?php echo (int) $item->id; ?>">
		<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">

		<div class="schiebenscheeten-form-section">
			<h3>Pflichtdaten</h3>
			<?php if ($missingCity || $missingBirth) : ?>
				<div class="schiebenscheeten-field-warnings">
					<?php if ($missingCity) : ?><span data-missing-warning="city">Wohnort bisher nicht eingetragen.</span><?php endif; ?>
					<?php if ($missingBirth) : ?><span data-missing-warning="birth">Geburtsdatum/Jahrgang bisher nicht eingetragen.</span><?php endif; ?>
				</div>
			<?php endif; ?>
			<div class="schiebenscheeten-required-grid">
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIRSTNAME'); ?><input name="firstname" required value="<?php echo htmlspecialchars((string) $item->firstname, ENT_QUOTES, 'UTF-8'); ?>"></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_LASTNAME'); ?><input name="lastname" required value="<?php echo htmlspecialchars((string) $item->lastname, ENT_QUOTES, 'UTF-8'); ?>"></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_CITY'); ?><input name="city" value="<?php echo htmlspecialchars((string) $item->city, ENT_QUOTES, 'UTF-8'); ?>"></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_DATE'); ?><input name="birth_date" type="date" value="<?php echo htmlspecialchars((string) $item->birth_date, ENT_QUOTES, 'UTF-8'); ?>"></label>
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_YEAR'); ?><input name="birth_year" type="number" value="<?php echo htmlspecialchars((string) $item->birth_year, ENT_QUOTES, 'UTF-8'); ?>"></label>
			</div>
		</div>

		<div class="schiebenscheeten-form-section schiebenscheeten-form-section--accent">
			<h3>Einschreibung</h3>
			<div class="schiebenscheeten-money-grid">
				<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_COMPETITION'); ?>
					<select name="competition_code" required>
						<?php foreach ($allowed as $code) : ?>
							<option value="<?php echo htmlspecialchars($code, ENT_QUOTES, 'UTF-8'); ?>" <?php echo (string) $item->competition_code === (string) $code ? 'selected' : ''; ?>>
								<?php echo htmlspecialchars((string) ($competitions[$code]->title ?? $code), ENT_QUOTES, 'UTF-8'); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</label>
				<div class="schiebenscheeten-fixed-fee"><span><?php echo Text::_('COM_SCHIEBENSCHEETEN_MAIN_FEE'); ?></span><strong><?php echo htmlspecialchars((string) $event->main_fee, ENT_QUOTES, 'UTF-8'); ?> €</strong></div>
				<?php if ($canViewDonation) : ?>
					<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_DONATION'); ?><input type="number" step="0.01" name="donation_amount" value="<?php echo htmlspecialchars((string) $item->donation_amount, ENT_QUOTES, 'UTF-8'); ?>"></label>
				<?php else : ?>
					<div class="schiebenscheeten-fixed-fee schiebenscheeten-fixed-fee--muted"><span><?php echo Text::_('COM_SCHIEBENSCHEETEN_DONATION'); ?></span><strong>nicht sichtbar</strong></div>
				<?php endif; ?>
			</div>
			<label>Notiz<textarea name="notes" rows="2"><?php echo htmlspecialchars((string) $item->notes, ENT_QUOTES, 'UTF-8'); ?></textarea></label>
		</div>

		<div class="schiebenscheeten-form-section schiebenscheeten-form-section--muted">
			<h3><?php echo Text::_('COM_SCHIEBENSCHEETEN_DETAILS'); ?></h3>
			<label>Stand
				<input type="text" value="<?php echo htmlspecialchars(RankService::getRankLabel($item, $event), ENT_QUOTES, 'UTF-8'); ?>" disabled>
				<input type="hidden" name="status_code" value="<?php echo htmlspecialchars((string) ($item->status_code ?? 'B'), ENT_QUOTES, 'UTF-8'); ?>">
			</label>
			<input type="hidden" name="household_confirmed" value="0">
			<label class="schiebenscheeten-checkbox"><input type="checkbox" name="household_confirmed" value="1" <?php echo !empty($item->household_confirmed) ? 'checked' : ''; ?>> <?php echo Text::_('COM_SCHIEBENSCHEETEN_HOUSEHOLD_CONFIRMED'); ?></label>
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_PHONE'); ?><input name="phone" value="<?php echo htmlspecialchars((string) $item->phone, ENT_QUOTES, 'UTF-8'); ?>"></label>
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_EMAIL'); ?><input name="email" type="email" value="<?php echo htmlspecialchars((string) $item->email, ENT_QUOTES, 'UTF-8'); ?>"></label>
			<label>Königsjahr<input name="king_year" type="number" value="<?php echo htmlspecialchars((string) $item->king_year, ENT_QUOTES, 'UTF-8'); ?>"></label>
			<input type="hidden" name="is_former_king" value="0">
			<label class="schiebenscheeten-checkbox"><input type="checkbox" name="is_former_king" value="1" <?php echo !empty($item->is_former_king) ? 'checked' : ''; ?>> Ehemaliger König</label>
			<label>Personen-Notiz<textarea name="participant_notes" rows="2"><?php echo htmlspecialchars((string) $item->participant_notes, ENT_QUOTES, 'UTF-8'); ?></textarea></label>
		</div>

		<div class="schiebenscheeten-form-actions">
			<button type="submit" class="btn btn-success"><span class="fa fa-check" aria-hidden="true"></span> Korrektur speichern</button>
		</div>
		<?php echo HTMLHelper::_('form.token'); ?>
	</form>
</section>
<script>
document.addEventListener('DOMContentLoaded', () => {
	const form = document.querySelector('.schiebenscheeten-registration-edit-form');
	const competitionCatalog = <?php echo json_encode($competitionPayload, JSON_UNESCAPED_UNICODE); ?>;
	const eventData = <?php echo json_encode($eventPayload, JSON_UNESCAPED_UNICODE); ?>;

	if (!form) {
		return;
	}

	const escapeHtml = (value) => String(value || '').replace(/[&<>"']/g, (char) => ({
		'&': '&amp;',
		'<': '&lt;',
		'>': '&gt;',
		'"': '&quot;',
		"'": '&#039;'
	}[char]));
	const isHarpstedt = (city) => String(city || '').trim().toLowerCase() === 'harpstedt';
	const ageAtEvent = () => {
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
	const allowedCompetitionCodes = () => {
		const city = form.querySelector('[name="city"]')?.value || '';
		const formerKing = Boolean(form.querySelector('input[type="checkbox"][name="is_former_king"]')?.checked);
		const age = ageAtEvent();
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
	const updateMissingWarnings = () => {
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
	const refreshCompetitionSelect = () => {
		const select = form.querySelector('select[name="competition_code"]');
		const previous = select.value;
		const allowed = allowedCompetitionCodes().filter((code) => competitionCatalog[code]);
		const next = allowed.includes(previous) ? previous : (allowed[0] || '');

		select.innerHTML = allowed.length
			? allowed.map((code) => `<option value="${escapeHtml(code)}">${escapeHtml(competitionCatalog[code].title)}</option>`).join('')
			: '<option value="">Keine gültige Auswahl</option>';
		select.value = next;

		form.querySelectorAll('.schiebenscheeten-competition-badge').forEach((badge) => {
			badge.textContent = next ? (competitionCatalog[next].short_title || competitionCatalog[next].title || next) : 'Keine Auswahl';
		});
	};
	const birthDateField = form.querySelector('[name="birth_date"]');
	const birthYearField = form.querySelector('[name="birth_year"]');

	if (birthDateField && birthYearField) {
		birthDateField.addEventListener('input', () => {
			const match = birthDateField.value.match(/^(\d{4})-\d{2}-\d{2}$/);

			if (match) {
				birthYearField.value = match[1];
			}
		});
	}

	['city', 'birth_date', 'birth_year', 'is_former_king'].forEach((name) => {
		const field = name === 'is_former_king'
			? form.querySelector('input[type="checkbox"][name="is_former_king"]')
			: form.querySelector(`[name="${name}"]`);

		if (field) {
			field.addEventListener('input', () => {
				updateMissingWarnings();
				refreshCompetitionSelect();
			});
			field.addEventListener('change', () => {
				updateMissingWarnings();
				refreshCompetitionSelect();
			});
		}
	});
	updateMissingWarnings();
});
</script>
