<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\DateTimeService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\RankService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$data = $this->data;
$event = $data['event'];
$items = $data['items'];
$rott = $data['rott'];
$totals = $data['totals'];
$competitionTotals = $data['competition_totals'];
$canAll = !empty($data['can_all']);
$canEdit = !empty($data['can_edit']);
$canViewMoney = !empty($data['can_view_money']);
$canViewDonationColumn = !empty($data['can_view_donation_column']);
$userRottId = (int) ($data['user_rott_id'] ?? 0);
$itemId = RouteService::itemId();
$itemIdQuery = RouteService::itemIdQuery($itemId);
$eventYearLabel = (int) ($event->calendar_year ?: $event->event_year);
$recruitYear = $eventYearLabel;
$isTestEvent = ($event->operation_mode ?? '') === 'test';
$rottTitle = $rott ? (string) $rott->title : 'Alle Rotts';
$overviewUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=registrations' . $itemIdQuery);
$startUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=start' . $itemIdQuery);
$registrationUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=registration' . $itemIdQuery);
$marchlistUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=marchlist&year=' . (int) $event->event_year . ((int) $data['rott_id'] > 0 ? '&rott_id=' . (int) $data['rott_id'] : '') . $itemIdQuery);
$returnUrl = base64_encode(Uri::getInstance()->toString());
$participantEditUrl = static function ($id): string {
	return RouteService::participantEdit((int) $id);
};
$recruitLabel = static function ($count): string {
	$count = (int) $count;

	return $count === 1 ? '1 Rekrut' : $count . ' Rekruten';
};
$columnCount = 8 + ($canAll ? 1 : 0) + ($canViewMoney ? 1 : 0) + ($canViewMoney && $canViewDonationColumn ? 1 : 0) + ($canEdit ? 1 : 0);
$statusLabels = [
	'B' => 'Bürgerschütze',
	'K' => 'Korporal',
	'O' => 'Offizier',
];
?>
<section class="schiebenscheeten-app schiebenscheeten-registration">
	<header class="schiebenscheeten-registration-hero">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow">Interne Rottliste</p>
			<h1><?php echo Text::_('COM_SCHIEBENSCHEETEN_REGISTRATIONS_TITLE'); ?></h1>
			<p>Schiebenscheeten <?php echo $eventYearLabel; ?> <?php echo $isTestEvent ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?></p>
		</div>
		<div class="schiebenscheeten-hero-stats schiebenscheeten-hero-stats--compact">
			<div class="schiebenscheeten-hero-current">
				<span>Rott</span>
				<strong><?php echo htmlspecialchars($rottTitle, ENT_QUOTES, 'UTF-8'); ?></strong>
				<em><?php echo (int) $totals->registrations; ?> eingeschrieben · <?php echo $recruitLabel($totals->recruits ?? 0); ?></em>
			</div>
			<div class="schiebenscheeten-hero-total">
				<span>Stand</span>
				<strong><?php echo htmlspecialchars((string) ($data['loaded_at_label'] ?? DateTimeService::format($data['loaded_at'], 'H:i')), ENT_QUOTES, 'UTF-8'); ?></strong>
			</div>
		</div>
	</header>

	<div class="schiebenscheeten-registration-toolbar">
		<a class="btn btn-secondary" href="<?php echo $startUrl; ?>"><span class="fa fa-home" aria-hidden="true"></span> Startseite</a>
		<a class="btn btn-primary" href="<?php echo $registrationUrl; ?>"><span class="fa fa-pencil" aria-hidden="true"></span> Einschreiben</a>
		<a class="btn btn-secondary" href="<?php echo $marchlistUrl; ?>"><span class="fa fa-list" aria-hidden="true"></span> Ausmarschliste</a>
		<a class="btn btn-secondary" href="<?php echo $overviewUrl; ?>"><span class="fa fa-refresh" aria-hidden="true"></span> Neu laden</a>
		<?php if ($canAll) : ?>
			<form action="<?php echo Route::_('index.php'); ?>" method="get" class="schiebenscheeten-inline-form">
				<input type="hidden" name="option" value="com_schiebenscheeten">
				<input type="hidden" name="view" value="registrations">
				<?php if ($itemId > 0) : ?><input type="hidden" name="Itemid" value="<?php echo $itemId; ?>"><?php endif; ?>
				<label>Rott
					<select name="rott_id" onchange="this.form.submit()">
						<option value="0">Alle Rotts</option>
						<?php foreach ($data['rotts'] as $option) : ?>
							<option value="<?php echo (int) $option->id; ?>" <?php echo (int) $data['rott_id'] === (int) $option->id ? 'selected' : ''; ?>>
								<?php echo htmlspecialchars((string) $option->title, ENT_QUOTES, 'UTF-8'); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</label>
			</form>
		<?php endif; ?>
	</div>

	<div class="schiebenscheeten-summary-grid">
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-users" aria-hidden="true"></span>
			<strong><?php echo (int) $totals->registrations; ?></strong>
			<small>Einschreibungen · davon <?php echo $recruitLabel($totals->recruits ?? 0); ?></small>
		</div>
		<?php foreach ($competitionTotals as $competitionTotal) : ?>
			<div class="schiebenscheeten-kpi">
				<span class="fa fa-bullseye" aria-hidden="true"></span>
				<strong><?php echo (int) $competitionTotal->registrations; ?></strong>
				<small><?php echo htmlspecialchars((string) ($competitionTotal->short_title ?: $competitionTotal->title ?: $competitionTotal->competition_code), ENT_QUOTES, 'UTF-8'); ?></small>
			</div>
		<?php endforeach; ?>
		<?php if ($canViewMoney) : ?>
			<div class="schiebenscheeten-kpi">
				<span class="fa fa-eur" aria-hidden="true"></span>
				<strong><?php echo number_format((float) $totals->total_amount, 2, ',', '.'); ?></strong>
				<small><?php echo $canViewDonationColumn ? 'Beitrag und eigene Spenden' : 'Beiträge'; ?></small>
			</div>
		<?php endif; ?>
	</div>

	<div class="schiebenscheeten-registration-table-panel">
		<div class="schiebenscheeten-panel-head">
			<h2><?php echo htmlspecialchars($rottTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
			<span>Momentaufnahme, Aktualisierung per F5</span>
		</div>
		<div class="schiebenscheeten-registration-table-wrap">
			<table class="table table-striped schiebenscheeten-registration-table">
				<thead>
					<tr>
						<th>Name</th>
						<th>Wohnort</th>
						<th>Jahrgang</th>
						<th>Ausmarschiert seit</th>
						<th>Stand</th>
						<th>Wettbewerb</th>
						<?php if ($canAll) : ?><th>Rott</th><?php endif; ?>
						<?php if ($canViewMoney) : ?>
							<th>Beitrag</th>
							<?php if ($canViewDonationColumn) : ?><th>Spende</th><?php endif; ?>
						<?php endif; ?>
						<th>Eingetragen</th>
						<th>Erfasst von</th>
						<?php if ($canEdit) : ?><th></th><?php endif; ?>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($items as $item) : ?>
						<?php $editUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=registrationedit&id=' . (int) $item->id . $itemIdQuery); ?>
						<?php $participantUrl = $participantEditUrl((int) $item->participant_id); ?>
						<?php $canDeleteRow = $canEdit && $userRottId > 0 && (int) $item->rott_id === $userRottId; ?>
						<tr>
							<td>
							<a class="schiebenscheeten-link-strong" href="<?php echo $participantUrl; ?>">
								<?php echo htmlspecialchars(trim($item->firstname . ' ' . $item->lastname), ENT_QUOTES, 'UTF-8'); ?>
							</a>
								<?php if ((int) ($item->marched_since_year ?: 0) === (int) $recruitYear) : ?><span class="schiebenscheeten-pill is-internal">Rekrut · 1. Jahr</span><?php endif; ?>
								<?php if (!empty($item->notes)) : ?><small><?php echo htmlspecialchars((string) $item->notes, ENT_QUOTES, 'UTF-8'); ?></small><?php endif; ?>
							</td>
							<td><?php echo htmlspecialchars((string) ($item->city ?: '-'), ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?php echo htmlspecialchars((string) ($item->birth_year ?: '-'), ENT_QUOTES, 'UTF-8'); ?></td>
							<td>
								<?php echo htmlspecialchars((string) ($item->marched_since_year ?: '-'), ENT_QUOTES, 'UTF-8'); ?>
								<?php if ((int) ($item->marched_year_count ?? 0) > 0) : ?>
									<small title="<?php echo htmlspecialchars((string) $item->marched_years, ENT_QUOTES, 'UTF-8'); ?>"><?php echo (int) $item->marched_year_count; ?> Ausmärsche</small>
								<?php endif; ?>
							</td>
							<td><?php echo htmlspecialchars(RankService::getRankLabel($item, $activeEvent), ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?php echo htmlspecialchars((string) ($item->competition_short_title ?: $item->competition_title ?: $item->competition_code), ENT_QUOTES, 'UTF-8'); ?></td>
							<?php if ($canAll) : ?><td><?php echo htmlspecialchars((string) $item->rott_title, ENT_QUOTES, 'UTF-8'); ?></td><?php endif; ?>
							<?php if ($canViewMoney) : ?>
								<td><?php echo number_format((float) $item->main_fee, 2, ',', '.'); ?></td>
								<?php if ($canViewDonationColumn) : ?><td><?php echo $item->donation_amount === null ? '-' : number_format((float) $item->donation_amount, 2, ',', '.'); ?></td><?php endif; ?>
							<?php endif; ?>
							<td><?php echo DateTimeService::format($item->checked_in_at, 'd.m. H:i'); ?></td>
							<td><?php echo htmlspecialchars((string) ($item->checked_in_by_name ?: '-'), ENT_QUOTES, 'UTF-8'); ?></td>
							<?php if ($canEdit) : ?>
								<td>
									<div class="schiebenscheeten-row-actions">
									<a class="btn btn-sm btn-secondary" href="<?php echo $participantUrl; ?>"><span class="fa fa-id-card-o" aria-hidden="true"></span> Person</a>
									<a class="btn btn-sm btn-secondary" href="<?php echo $editUrl; ?>"><span class="fa fa-pencil" aria-hidden="true"></span> Einschreibung</a>
										<?php if ($canDeleteRow) : ?>
											<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=registration.deleteRegistration' . $itemIdQuery); ?>" method="post" onsubmit="return confirm('Diese Einschreibung wirklich entfernen? Die Person bleibt in der Datenbank.');">
												<input type="hidden" name="registration_id" value="<?php echo (int) $item->id; ?>">
												<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">
												<?php echo HTMLHelper::_('form.token'); ?>
												<button type="submit" class="btn btn-sm btn-danger"><span class="fa fa-times" aria-hidden="true"></span> Entschreiben</button>
											</form>
										<?php endif; ?>
									</div>
								</td>
							<?php endif; ?>
						</tr>
					<?php endforeach; ?>
					<?php if (!$items) : ?>
						<tr><td colspan="<?php echo $columnCount; ?>">Noch keine Einschreibungen vorhanden.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
