<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

$data = $this->data;
$event = $data['event'];
$eventYearLabel = $event ? (int) ($event->calendar_year ?: $event->event_year) : '';
$isTestEvent = $event && (($event->operation_mode ?? '') === 'test');
$rottTitle = (string) ($data['rott']->title ?? '');
$rottStats = $data['rott_stats'] ?? ['rotts' => [], 'total' => 0, 'current' => null];
$currentRottStat = $rottStats['current'] ?? null;
$afterpartyFee = (string) ($data['afterparty_fee'] ?? ($event->afterparty_fee ?? '0.00'));
$afterpartyFeeLabel = $rottTitle !== '' ? 'Beitrag ' . $rottTitle : 'Rott-Beitrag';
$itemId = RouteService::itemId();
$itemIdQuery = RouteService::itemIdQuery($itemId);
$tokenName = Session::getFormToken();
$searchEndpoint = RouteService::route('index.php?option=com_schiebenscheeten' . $itemIdQuery . '&task=afterparty.search&format=json&tmpl=component&q=', false);
$actionEndpoint = RouteService::route('index.php?option=com_schiebenscheeten' . $itemIdQuery . '&task=afterparty.checkIn', false);
$startUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=start' . $itemIdQuery);
?>
<section class="schiebenscheeten-app schiebenscheeten-registration schiebenscheeten-afterparty">
	<header class="schiebenscheeten-registration-hero">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow">Nachfeier-Arbeitsplatz</p>
			<h1><?php echo Text::_('COM_SCHIEBENSCHEETEN_AFTERPARTY_TITLE'); ?></h1>
			<p>Schiebenscheeten <?php echo $eventYearLabel; ?> <?php echo $isTestEvent ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?></p>
		</div>
		<div class="schiebenscheeten-hero-stats">
			<div class="schiebenscheeten-hero-current">
				<span>Dein Rott</span>
				<strong><?php echo htmlspecialchars($rottTitle, ENT_QUOTES, 'UTF-8'); ?></strong>
				<em><?php echo (int) ($currentRottStat['registrations'] ?? 0); ?> Teilnehmer</em>
			</div>
			<div class="schiebenscheeten-hero-rotts" aria-label="Nachfeier-Teilnehmer nach Rott">
				<?php foreach ($rottStats['rotts'] as $stat) : ?>
					<div class="schiebenscheeten-hero-rott<?php echo !empty($stat['is_current']) ? ' is-current' : ''; ?>">
						<span><?php echo htmlspecialchars((string) $stat['title'], ENT_QUOTES, 'UTF-8'); ?></span>
						<strong><?php echo (int) $stat['registrations']; ?></strong>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="schiebenscheeten-hero-total">
				<span>Gesamt</span>
				<strong><?php echo (int) ($rottStats['total'] ?? 0); ?></strong>
			</div>
		</div>
	</header>

	<?php if (!$event) : ?>
		<p class="alert alert-warning"><?php echo Text::_('COM_SCHIEBENSCHEETEN_ERROR_NO_ACTIVE_EVENT'); ?></p>
	<?php elseif (!$data['is_open']) : ?>
		<p class="alert alert-warning"><?php echo Text::_('COM_SCHIEBENSCHEETEN_ERROR_CLOSED_AFTERPARTY'); ?></p>
	<?php else : ?>
		<div class="schiebenscheeten-registration-layout">
			<aside class="schiebenscheeten-registration-sidebar">
				<div class="schiebenscheeten-registration-card schiebenscheeten-registration-card--search">
					<div class="schiebenscheeten-registration-card__head">
						<div>
							<h2><span class="fa fa-search" aria-hidden="true"></span> Teilnehmer suchen</h2>
							<p>Person auswählen, Rott-Beitrag prüfen und Teilnahme speichern.</p>
						</div>
						<div class="schiebenscheeten-registration-card__actions">
							<a class="btn btn-secondary" href="<?php echo $startUrl; ?>"><span class="fa fa-home" aria-hidden="true"></span> Startseite</a>
						</div>
					</div>
					<div class="schiebenscheeten-afterparty-controls">
						<form action="<?php echo Route::_('index.php'); ?>" method="get" class="schiebenscheeten-search">
							<input type="hidden" name="option" value="com_schiebenscheeten">
							<input type="hidden" name="view" value="afterparty">
							<?php if ($itemId > 0) : ?><input type="hidden" name="Itemid" value="<?php echo $itemId; ?>"><?php endif; ?>
							<label for="afterparty-q"><?php echo Text::_('COM_SCHIEBENSCHEETEN_SEARCH'); ?></label>
							<input id="afterparty-q" name="q" type="search" value="<?php echo htmlspecialchars($data['search'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo Text::_('COM_SCHIEBENSCHEETEN_SEARCH_HINT'); ?>" autocomplete="off" autofocus>
							<button type="submit" class="btn btn-primary"><span class="fa fa-search" aria-hidden="true"></span> Suchen</button>
						</form>
						<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=afterparty.saveFee' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-afterparty-fee-form">
							<label>
								<span><?php echo htmlspecialchars($afterpartyFeeLabel, ENT_QUOTES, 'UTF-8'); ?></span>
								<input type="number" step="0.01" name="afterparty_fee" value="<?php echo htmlspecialchars($afterpartyFee, ENT_QUOTES, 'UTF-8'); ?>">
							</label>
							<button type="submit" class="btn btn-primary"><span class="fa fa-save" aria-hidden="true"></span> Speichern</button>
							<?php echo HTMLHelper::_('form.token'); ?>
						</form>
					</div>
					<div id="schiebenscheeten-afterparty-quick-results" class="schiebenscheeten-quick-results" aria-live="polite"></div>
				</div>
			</aside>

			<main class="schiebenscheeten-registration-main">
				<div id="schiebenscheeten-afterparty-selected-card" class="schiebenscheeten-selected-card">
					<div class="schiebenscheeten-registration-empty">
						<span class="fa fa-user-plus" aria-hidden="true"></span>
						<h2>Keine Person ausgewählt</h2>
					</div>
				</div>

				<button type="button" id="btn-toggle-rekrut" class="btn btn-outline-secondary" style="width: 100%; margin: 1rem 0; border: 2px dashed #aaa; padding: 1rem; font-weight: bold; background: transparent; color: #555;">
					<span class="fa fa-user-plus" aria-hidden="true"></span> Rekrut / Neuanlage erfassen
				</button>

				<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=afterparty.registerNew' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-card schiebenscheeten-new-person schiebenscheeten-afterparty-new" id="form-rekrut" style="display: none;">
					<h2><span class="fa fa-user-plus" aria-hidden="true"></span> Neue Person</h2>
					<div class="schiebenscheeten-form-section">
						<h3>Pflichtdaten</h3>
						<div class="schiebenscheeten-required-grid schiebenscheeten-afterparty-person-grid">
							<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIRSTNAME'); ?><input name="firstname" required></label>
							<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_LASTNAME'); ?><input name="lastname" required></label>
							<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_CITY'); ?><input name="city" required value="Harpstedt"></label>
							<label>Ausmarschiert seit<input name="marched_since_year" type="number"></label>
							<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_DATE'); ?><input name="birth_date" type="date"></label>
							<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_YEAR'); ?><input name="birth_year" type="number"></label>
							<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_PHONE'); ?><input name="phone"></label>
							<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_EMAIL'); ?><input name="email" type="email"></label>
						</div>
						<label>Personen-Notiz<textarea name="participant_notes" rows="2"></textarea></label>
					</div>
					<div class="schiebenscheeten-form-section schiebenscheeten-form-section--accent">
						<h3>Nachfeier</h3>
						<div class="schiebenscheeten-money-grid schiebenscheeten-afterparty-money-grid">
							<div class="schiebenscheeten-fixed-fee"><span>Beitrag</span><strong><?php echo htmlspecialchars($afterpartyFee, ENT_QUOTES, 'UTF-8'); ?> €</strong></div>
							<label>Spende<input type="number" step="0.01" name="donation_amount" value="0"></label>
							<div class="schiebenscheeten-form-actions">
								<button type="submit" class="btn btn-success"><span class="fa fa-user-plus" aria-hidden="true"></span> <?php echo Text::_('COM_SCHIEBENSCHEETEN_SAVE'); ?></button>
							</div>
						</div>
						<label>Notiz<textarea name="notes" rows="2"></textarea></label>
					</div>
					<?php echo HTMLHelper::_('form.token'); ?>
				</form>
			</main>
		</div>
	<?php endif; ?>
</section>
<script>
document.addEventListener('DOMContentLoaded', () => {
	const input = document.getElementById('afterparty-q');
	const box = document.getElementById('schiebenscheeten-afterparty-quick-results');
	const selected = document.getElementById('schiebenscheeten-afterparty-selected-card');
	const endpoint = <?php echo json_encode($searchEndpoint); ?>;
	const actionEndpoint = <?php echo json_encode($actionEndpoint); ?>;
	const tokenName = <?php echo json_encode($tokenName); ?>;
	const defaultFee = <?php echo json_encode($afterpartyFee); ?>;

	if (!input || !box || !selected) {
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

	const bindBirthYearSync = (rootNode) => {
		rootNode.querySelectorAll('form').forEach((form) => {
			if (form.dataset.birthYearSyncBound === '1') {
				return;
			}

			const birthDateField = form.querySelector('[name="birth_date"]');
			const birthYearField = form.querySelector('[name="birth_year"]');

			if (!birthDateField || !birthYearField) {
				return;
			}

			form.dataset.birthYearSyncBound = '1';
			const sync = () => {
				const match = birthDateField.value.match(/^(\d{4})-\d{2}-\d{2}$/);

				if (match) {
					birthYearField.value = match[1];
				}
			};
			birthDateField.addEventListener('input', sync);
			birthDateField.addEventListener('change', sync);
		});
	};

	const render = (items) => {
		if (!items.length) {
			box.innerHTML = '<div class="schiebenscheeten-quick-empty">Keine Treffer</div>';
			return;
		}

		box.innerHTML = items.map((item) => {
			const status = item.afterparty_registered
				? `<span class="schiebenscheeten-pill is-warning">Nachfeier ${item.can_update ? 'erfasst' : 'über ' + escapeHtml(item.afterparty_rott || 'anderes Rott')}</span>`
				: '<span class="schiebenscheeten-pill">noch offen</span>';

			return `<button type="button" class="schiebenscheeten-quick-item" data-person-id="${item.id}">
				<strong>${escapeHtml(item.name)}</strong>
				<span>${escapeHtml(item.city || '-')} · ${escapeHtml(item.current_rott || '-')} · seit ${escapeHtml(item.marched_since_year || '-')}</span>
				<span class="schiebenscheeten-result-pills">${status}</span>
			</button>`;
		}).join('');

		box.querySelectorAll('[data-person-id]').forEach((button) => {
			const item = items.find((entry) => String(entry.id) === button.dataset.personId);
			button.addEventListener('click', () => selectItem(item));
		});
	};

	const selectedMeta = (item, extra = '') => `<div class="schiebenscheeten-person-head">
		<div>
			<span class="schiebenscheeten-person-head__label">Ausgewählte Person</span>
			<h2>${escapeHtml(item.name)}</h2>
			<div class="schiebenscheeten-meta-row">
				<span>Rott: ${escapeHtml(item.current_rott || '-')}</span>
				<span>${escapeHtml(item.city || '-')}</span>
				<span>Ausmarschiert seit: ${escapeHtml(item.marched_since_year || '-')}</span>
				${item.marched_year_count ? `<span title="${escapeHtml(item.marched_years || '')}">${escapeHtml(item.marched_year_count)} Ausmärsche</span>` : ''}
				${extra}
			</div>
		</div>
	</div>`;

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

		if (item.afterparty_registered && !item.can_update) {
			selected.innerHTML = `<section class="schiebenscheeten-card schiebenscheeten-card--active">
				${selectedMeta(item, `<span class="schiebenscheeten-pill is-warning">Bereits über ${escapeHtml(item.afterparty_rott || 'anderes Rott')} erfasst</span>`)}
				<p class="alert alert-warning">Diese Person wurde bereits für die Nachfeier erfasst. Korrigieren kann nur das erfassende Rott.</p>
			</section>`;
			return;
		}

		const buttonText = item.afterparty_registered ? 'Korrigieren' : <?php echo json_encode(Text::_('COM_SCHIEBENSCHEETEN_SAVE')); ?>;
		const registeredPill = item.afterparty_registered ? '<span class="schiebenscheeten-pill is-warning">Nachfeier erfasst</span>' : '';
		const donationField = (!item.afterparty_registered || item.can_view_donation)
			? `<label>Spende<input type="number" step="0.01" name="donation_amount" value="${escapeHtml(item.donation_amount || '0')}"></label>`
			: '<div class="schiebenscheeten-fixed-fee schiebenscheeten-fixed-fee--muted"><span>Spende</span><strong>nicht sichtbar</strong></div>';

		selected.innerHTML = `<form action="${actionEndpoint}" method="post" class="schiebenscheeten-card schiebenscheeten-card--active schiebenscheeten-person-form">
			${selectedMeta(item, registeredPill)}
			<input type="hidden" name="participant_id" value="${item.id}">
			<div class="schiebenscheeten-form-section schiebenscheeten-form-section--accent">
				<h3>Nachfeier</h3>
				<div class="schiebenscheeten-money-grid schiebenscheeten-afterparty-money-grid">
					<div class="schiebenscheeten-fixed-fee"><span>Beitrag</span><strong>${escapeHtml(item.amount || defaultFee)} €</strong></div>
					${donationField}
					<div class="schiebenscheeten-form-actions">
						<button type="submit" class="btn btn-success"><span class="fa fa-check" aria-hidden="true"></span> ${buttonText}</button>
					</div>
				</div>
				<label>Notiz<textarea name="notes" rows="2">${escapeHtml(item.notes || '')}</textarea></label>
			</div>
			<div class="schiebenscheeten-form-section">
				<h3>Personendaten</h3>
				<div class="schiebenscheeten-required-grid schiebenscheeten-afterparty-person-grid">
					<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIRSTNAME'); ?><input name="firstname" required value="${escapeHtml(item.firstname || '')}"></label>
					<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_LASTNAME'); ?><input name="lastname" required value="${escapeHtml(item.lastname || '')}"></label>
					<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_CITY'); ?><input name="city" required value="${escapeHtml(item.city || '')}"></label>
					<label>Ausmarschiert seit<input name="marched_since_year" type="number" value="${escapeHtml(item.marched_since_year || '')}"></label>
					<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_DATE'); ?><input name="birth_date" type="date" value="${escapeHtml(item.birth_date || '')}"></label>
					<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_BIRTH_YEAR'); ?><input name="birth_year" type="number" value="${escapeHtml(item.birth_year || '')}"></label>
					<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_PHONE'); ?><input name="phone" value="${escapeHtml(item.phone || '')}"></label>
					<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_EMAIL'); ?><input name="email" type="email" value="${escapeHtml(item.email || '')}"></label>
				</div>
				<label>Personen-Notiz<textarea name="participant_notes" rows="2">${escapeHtml(item.participant_notes || '')}</textarea></label>
			</div>
			<input type="hidden" name="${tokenName}" value="1">
		</form>`;
		bindBirthYearSync(selected);
		(selected.querySelector('input[name="donation_amount"]') || selected.querySelector('textarea[name="notes"]'))?.focus();
	};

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
	bindBirthYearSync(document);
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
