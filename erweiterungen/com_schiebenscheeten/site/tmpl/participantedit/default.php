<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Harpstedt\Component\Schiebenscheeten\Site\Service\RankService;

$data = $this->data;
$participant = $data['participant'];
$history = $data['history'];
$registrations = $data['registrations'];
$activeEvent = $data['active_event'];
$currentRegistration = $data['current_registration'];
$rotts = $data['rotts'];
$canEditCore = (bool) $data['can_edit_core'];
$canEditHonors = (bool) $data['can_edit_honors'];
$canEditHistory = (bool) $data['can_edit_history'];
$canAll = (bool) $data['can_all'];
$userRottId = (int) $data['user_rott_id'];
$itemId = RouteService::itemId();
$itemIdQuery = RouteService::itemIdQuery($itemId);
$returnUrl = base64_encode(Uri::getInstance()->toString());
$name = trim($participant->firstname . ' ' . $participant->lastname);
$historyYear = (int) ($participant->marched_since_year ?: ($activeEvent->event_year ?? date('Y')));
$startUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=start' . $itemIdQuery);
$marchlistUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=marchlist&year=' . $historyYear . ((int) $participant->current_rott_id > 0 ? '&rott_id=' . (int) $participant->current_rott_id : '') . $itemIdQuery);
$registrationEditUrl = $currentRegistration ? RouteService::route('index.php?option=com_schiebenscheeten&view=registrationedit&id=' . (int) $currentRegistration->id . $itemIdQuery) : '';
$personHints = [];
if ((int) ($participant->marched_since_year ?? 0) <= 0 || (int) ($participant->marched_year_count ?? 0) <= 0) {
	$personHints[] = 'Erster Ausmarsch fehlt. Bitte bei Gelegenheit ein Ausmarschjahr nachtragen.';
}
if (empty($participant->birth_year)) {
	$personHints[] = 'Jahrgang fehlt. Bitte bei Gelegenheit ergänzen, wenn bekannt.';
}
?>
<section class="schiebenscheeten-app schiebenscheeten-registration schiebenscheeten-person-editor">
	<header class="schiebenscheeten-registration-hero">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow">Personenakte</p>
			<h1><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></h1>
			<p>
				<?php echo htmlspecialchars((string) ($participant->current_rott_title ?: 'Kein aktuelles Rott'), ENT_QUOTES, 'UTF-8'); ?>
				· Ausmarschiert seit <?php echo htmlspecialchars((string) ($participant->marched_since_year ?: '-'), ENT_QUOTES, 'UTF-8'); ?>
				<?php echo $participant->is_deceased ? '<span class="schiebenscheeten-mode-badge">Archiv</span>' : ''; ?>
			</p>
		</div>
		<div class="schiebenscheeten-hero-stats schiebenscheeten-hero-stats--compact">
			<div class="schiebenscheeten-hero-current">
				<span>Ausmärsche</span>
				<strong><?php echo (int) $participant->marched_year_count; ?></strong>
				<em><?php echo htmlspecialchars((string) ($participant->marched_years ?: 'keine Historie'), ENT_QUOTES, 'UTF-8'); ?></em>
			</div>
			<div class="schiebenscheeten-hero-total">
				<span>Stand</span>
				<strong><?php echo htmlspecialchars(RankService::getRankLabel($participant, $activeEvent), ENT_QUOTES, 'UTF-8'); ?></strong>
			</div>
		</div>
	</header>

	<div class="schiebenscheeten-registration-toolbar">
		<a class="btn btn-secondary" href="<?php echo $startUrl; ?>"><span class="fa fa-home" aria-hidden="true"></span> Startseite</a>
		<a class="btn btn-secondary" href="<?php echo $marchlistUrl; ?>"><span class="fa fa-list" aria-hidden="true"></span> Ausmarschliste</a>
		<?php if ($currentRegistration && $registrationEditUrl) : ?>
			<a class="btn btn-primary" href="<?php echo $registrationEditUrl; ?>"><span class="fa fa-pencil" aria-hidden="true"></span> Einschreibung <?php echo (int) $currentRegistration->event_year; ?></a>
		<?php endif; ?>
	</div>

	<?php if ($personHints) : ?>
		<div class="alert alert-warning schiebenscheeten-person-hints">
			<strong>Hinweis zur Datenpflege:</strong>
			<?php echo htmlspecialchars(implode(' ', $personHints), ENT_QUOTES, 'UTF-8'); ?>
		</div>
	<?php endif; ?>

	<div class="schiebenscheeten-person-editor-layout">
		<div class="schiebenscheeten-person-editor-main">
			<section class="schiebenscheeten-registration-table-panel">
				<div class="schiebenscheeten-panel-head">
					<h2>Stammdaten</h2>
					<span><?php echo $canEditCore ? 'bearbeitbar' : 'nur lesen'; ?></span>
				</div>

				<?php if ($canEditCore) : ?>
					<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=participant.savePerson' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-person-editor-form">
						<input type="hidden" name="scope" value="core">
						<input type="hidden" name="participant_id" value="<?php echo (int) $participant->id; ?>">
						<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">

						<div class="schiebenscheeten-form-section">
							<h3>Pflichtdaten</h3>
							<div class="schiebenscheeten-required-grid">
								<label>Vorname<input name="firstname" required value="<?php echo htmlspecialchars((string) $participant->firstname, ENT_QUOTES, 'UTF-8'); ?>"></label>
								<label>Name<input name="lastname" required value="<?php echo htmlspecialchars((string) $participant->lastname, ENT_QUOTES, 'UTF-8'); ?>"></label>
								<label>Wohnort<input name="city" value="<?php echo htmlspecialchars((string) $participant->city, ENT_QUOTES, 'UTF-8'); ?>"></label>
								<label>Geburtsdatum<input name="birth_date" type="date" value="<?php echo htmlspecialchars((string) $participant->birth_date, ENT_QUOTES, 'UTF-8'); ?>"></label>
								<label>Jahrgang<input name="birth_year" type="number" value="<?php echo htmlspecialchars((string) $participant->birth_year, ENT_QUOTES, 'UTF-8'); ?>"></label>
								<label>Ausmarschiert seit<input name="marched_since_year" type="number" value="<?php echo htmlspecialchars((string) ($participant->marched_since_year ?? ''), ENT_QUOTES, 'UTF-8'); ?>"></label>
							</div>
						</div>

						<div class="schiebenscheeten-form-section schiebenscheeten-form-section--muted">
							<h3>Details</h3>
							<div class="schiebenscheeten-required-grid">
								<label>Stand
									<input type="text" value="<?php echo htmlspecialchars(RankService::getRankLabel($participant, $activeEvent), ENT_QUOTES, 'UTF-8'); ?>" disabled>
									<input type="hidden" name="status_code" value="<?php echo htmlspecialchars((string) ($participant->status_code ?: 'B'), ENT_QUOTES, 'UTF-8'); ?>">
								</label>
								<label>Aktuelles Rott
									<select name="current_rott_id">
										<option value="">Kein Rott</option>
										<?php foreach ($rotts as $rott) : ?>
											<?php if (!$canAll && (int) $rott->id !== $userRottId && (int) $rott->id !== (int) $participant->current_rott_id) : ?>
												<?php continue; ?>
											<?php endif; ?>
											<option value="<?php echo (int) $rott->id; ?>" <?php echo (int) $participant->current_rott_id === (int) $rott->id ? 'selected' : ''; ?>><?php echo htmlspecialchars((string) $rott->title, ENT_QUOTES, 'UTF-8'); ?></option>
										<?php endforeach; ?>
									</select>
								</label>
								<label>Telefon<input name="phone" value="<?php echo htmlspecialchars((string) $participant->phone, ENT_QUOTES, 'UTF-8'); ?>"></label>
								<label>E-Mail<input name="email" type="email" value="<?php echo htmlspecialchars((string) $participant->email, ENT_QUOTES, 'UTF-8'); ?>"></label>
								<label>Königsjahr<input name="king_year" type="number" value="<?php echo htmlspecialchars((string) $participant->king_year, ENT_QUOTES, 'UTF-8'); ?>"></label>
							</div>
							<input type="hidden" name="household_confirmed" value="0">
							<label class="schiebenscheeten-checkbox"><input type="checkbox" name="household_confirmed" value="1" <?php echo !empty($participant->household_confirmed) ? 'checked' : ''; ?>> Eigener Hausstand bestätigt</label>
							<input type="hidden" name="is_former_king" value="0">
							<label class="schiebenscheeten-checkbox"><input type="checkbox" name="is_former_king" value="1" <?php echo !empty($participant->is_former_king) ? 'checked' : ''; ?>> Ehemaliger König</label>
							<?php if ($canAll) : ?>
								<input type="hidden" name="is_deceased" value="0">
								<label class="schiebenscheeten-checkbox"><input type="checkbox" name="is_deceased" value="1" <?php echo !empty($participant->is_deceased) ? 'checked' : ''; ?>> Verstorben / Archiv</label>
							<?php endif; ?>
							<label>Interne Notiz<textarea name="notes" rows="3"><?php echo htmlspecialchars((string) $participant->notes, ENT_QUOTES, 'UTF-8'); ?></textarea></label>
						</div>

						<div class="schiebenscheeten-form-actions">
							<button type="submit" class="btn btn-success"><span class="fa fa-save" aria-hidden="true"></span> Person speichern</button>
						</div>
						<?php echo HTMLHelper::_('form.token'); ?>
					</form>
				<?php else : ?>
					<div class="schiebenscheeten-person-readonly">
						<div><span>Wohnort</span><strong><?php echo htmlspecialchars((string) ($participant->city ?: '-'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
						<div><span>Jahrgang</span><strong><?php echo htmlspecialchars((string) ($participant->birth_year ?: '-'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
						<div><span>Geburtsdatum</span><strong><?php echo htmlspecialchars((string) ($participant->birth_date ?: '-'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
						<div><span>Ausmarschiert seit</span><strong><?php echo htmlspecialchars((string) ($participant->marched_since_year ?: '-'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
						<div><span>Aktuelles Rott</span><strong><?php echo htmlspecialchars((string) ($participant->current_rott_title ?: '-'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
					</div>
				<?php endif; ?>
			</section>

			<?php if ($canEditHonors) : ?>
				<section class="schiebenscheeten-registration-table-panel">
					<div class="schiebenscheeten-panel-head">
						<h2>Jubiläen und Ehrungen</h2>
						<span>Korporalpflege</span>
					</div>
					<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=participant.savePerson' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-person-editor-form">
						<input type="hidden" name="scope" value="honors">
						<input type="hidden" name="participant_id" value="<?php echo (int) $participant->id; ?>">
						<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">
						<div class="schiebenscheeten-required-grid">
							<label>40 Jahre<input type="number" name="anniversary_40" value="<?php echo htmlspecialchars((string) $participant->anniversary_40, ENT_QUOTES, 'UTF-8'); ?>"></label>
							<label>50 Jahre<input type="number" name="anniversary_50" value="<?php echo htmlspecialchars((string) $participant->anniversary_50, ENT_QUOTES, 'UTF-8'); ?>"></label>
							<label>60 Jahre<input type="number" name="anniversary_60" value="<?php echo htmlspecialchars((string) $participant->anniversary_60, ENT_QUOTES, 'UTF-8'); ?>"></label>
							<label>70 Jahre<input type="number" name="anniversary_70" value="<?php echo htmlspecialchars((string) $participant->anniversary_70, ENT_QUOTES, 'UTF-8'); ?>"></label>
							<label>Ehrungen<input name="honors" value="<?php echo htmlspecialchars((string) $participant->honors, ENT_QUOTES, 'UTF-8'); ?>"></label>
						</div>
						<div class="schiebenscheeten-form-actions">
							<button type="submit" class="btn btn-primary"><span class="fa fa-save" aria-hidden="true"></span> Jubiläen speichern</button>
						</div>
						<?php echo HTMLHelper::_('form.token'); ?>
					</form>
				</section>
			<?php endif; ?>
		</div>

		<aside class="schiebenscheeten-person-editor-side">
			<section class="schiebenscheeten-registration-table-panel">
				<div class="schiebenscheeten-panel-head">
					<h2>Ausmarschhistorie</h2>
					<span><?php echo count($history); ?> Einträge</span>
				</div>

				<div class="schiebenscheeten-history-years">
					<?php foreach ($history as $entry) : ?>
						<?php $canDeleteEntry = $canEditHistory && empty($entry->has_registration); ?>
						<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=participant.deleteHistory' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-history-year">
							<input type="hidden" name="participant_id" value="<?php echo (int) $participant->id; ?>">
							<input type="hidden" name="history_id" value="<?php echo (int) $entry->id; ?>">
							<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">
							<strong><?php echo (int) $entry->marched_year; ?></strong>
							<?php if ($canDeleteEntry) : ?>
								<button type="submit" class="schiebenscheeten-history-year__delete" aria-label="Ausmarschjahr <?php echo (int) $entry->marched_year; ?> entfernen" onclick="return confirm('Dieses Ausmarschjahr wirklich entfernen?');"><span class="fa fa-times" aria-hidden="true"></span></button>
								<?php echo HTMLHelper::_('form.token'); ?>
							<?php endif; ?>
						</form>
					<?php endforeach; ?>

					<?php if (!$history) : ?>
						<p class="schiebenscheeten-muted">Noch keine Ausmarschhistorie vorhanden.</p>
					<?php endif; ?>
				</div>

				<?php if ($canEditHistory) : ?>
					<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=participant.saveHistory' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-history-add">
						<input type="hidden" name="participant_id" value="<?php echo (int) $participant->id; ?>">
						<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">
						<h3>Ausmarschjahr ergänzen</h3>
						<div class="schiebenscheeten-history-add-row">
							<label>Jahr<input type="number" name="marched_year" min="1800" max="2200" required></label>
							<button type="submit" class="btn btn-primary"><span class="fa fa-plus" aria-hidden="true"></span> Hinzufügen</button>
						</div>
						<?php echo HTMLHelper::_('form.token'); ?>
					</form>
				<?php endif; ?>
			</section>

			<section class="schiebenscheeten-registration-table-panel">
				<div class="schiebenscheeten-panel-head">
					<h2>Einschreibungen</h2>
					<span><?php echo count($registrations); ?> Jahre</span>
				</div>
				<div class="schiebenscheeten-mini-list">
					<?php foreach ($registrations as $registration) : ?>
						<a href="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&view=registrationedit&id=' . (int) $registration->id . $itemIdQuery); ?>">
							<strong><?php echo (int) $registration->event_year; ?></strong>
							<span><?php echo htmlspecialchars((string) $registration->rott_title, ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars((string) ($registration->competition_short_title ?: $registration->competition_title ?: $registration->competition_code), ENT_QUOTES, 'UTF-8'); ?></span>
						</a>
					<?php endforeach; ?>
					<?php if (!$registrations) : ?>
						<p class="schiebenscheeten-muted">Keine Einschreibungen gespeichert.</p>
					<?php endif; ?>
				</div>
			</section>
		</aside>
	</div>
</section>
<script>
document.addEventListener('DOMContentLoaded', () => {
	const birthDate = document.querySelector('.schiebenscheeten-person-editor input[name="birth_date"]');
	const birthYear = document.querySelector('.schiebenscheeten-person-editor input[name="birth_year"]');

	if (!birthDate || !birthYear) {
		return;
	}

	birthDate.addEventListener('input', () => {
		const match = birthDate.value.match(/^(\d{4})-\d{2}-\d{2}$/);

		if (match) {
			birthYear.value = match[1];
		}
	});
});
</script>
