<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Administrator\Service\DateTimeService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$stats = $this->stats;
$isTest = ($stats['operation_mode'] ?? '') === 'test';
$moneyTotal = (float) $stats['main_fee_total'] + (float) $stats['main_donation_total'];
$afterpartyTotal = (float) $stats['afterparty_amount_total'] + (float) $stats['afterparty_donation_total'];
$canViewDonations = !empty($stats['can_view_donations']);
$eventTitle = $stats['event_title'] ?: (($isTest ? 'Testbestand ' : 'Echtbetrieb ') . (int) $stats['calendar_year']);
$formatMoney = static fn($value) => number_format((float) $value, 2, ',', '.') . ' €';
$formatNumber = static fn($value) => number_format((float) $value, 0, ',', '.');
$recruitLabel = static function ($count) use ($formatNumber): string {
	$count = (int) $count;

	return $count === 1 ? '1 Rekrut' : $formatNumber($count) . ' Rekruten';
};
$formatDate = static fn($date) => $date ? HTMLHelper::_('date', $date, 'd.m.Y') : '-';
$statusClass = static fn($value) => $value ? 'is-ok' : 'is-muted';
$statusText = static fn($value, $open = 'offen', $closed = 'geschlossen') => $value ? $open : $closed;
?>
<section class="schiebenscheeten-dashboard schiebenscheeten-admin-page">
	<header class="schiebenscheeten-dashboard__header schiebenscheeten-admin-hero">
		<div>
			<p class="schiebenscheeten-dashboard__eyebrow">Aktuelles Arbeitsjahr</p>
			<h1><?php echo htmlspecialchars($eventTitle, ENT_QUOTES, 'UTF-8'); ?><?php echo $isTest ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?></h1>
			<p><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_PFINGSTDIENSTAG'); ?>: <?php echo $formatDate($stats['pfingstdienstag']); ?> · Nachfeier: <?php echo $formatDate($stats['afterparty_date']); ?></p>
		</div>
		<div class="schiebenscheeten-dashboard__actions">
			<a class="btn btn-primary" href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=events'); ?>"><span class="fa fa-calendar" aria-hidden="true"></span> Jahre</a>
			<a class="btn btn-secondary" href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=access'); ?>"><span class="fa fa-users" aria-hidden="true"></span> Benutzer</a>
			<a class="btn btn-secondary" href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=participants'); ?>"><span class="fa fa-address-book" aria-hidden="true"></span> Personen</a>
			<a class="btn btn-secondary" href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=audit'); ?>"><span class="fa fa-history" aria-hidden="true"></span> Änderungen</a>
			<a class="btn btn-secondary" href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=import'); ?>"><span class="fa fa-upload" aria-hidden="true"></span> Import</a>
		</div>
	</header>

	<div class="schiebenscheeten-status-row">
		<span class="schiebenscheeten-status <?php echo $statusClass($stats['registration_open']); ?>"><span class="fa fa-pencil" aria-hidden="true"></span> Einschreiben <?php echo $statusText($stats['registration_open']); ?></span>
		<span class="schiebenscheeten-status <?php echo $statusClass($stats['shooting_open']); ?>"><span class="fa fa-bullseye" aria-hidden="true"></span> Schießen <?php echo $statusText($stats['shooting_open']); ?></span>
		<span class="schiebenscheeten-status <?php echo $statusClass($stats['afterparty_open']); ?>"><span class="fa fa-ticket" aria-hidden="true"></span> Nachfeier <?php echo $statusText($stats['afterparty_open']); ?></span>
		<span class="schiebenscheeten-status <?php echo $statusClass($stats['live_public']); ?>"><span class="fa fa-signal" aria-hidden="true"></span> Live <?php echo $statusText($stats['live_public'], 'öffentlich', 'intern'); ?></span>
		<span class="schiebenscheeten-status <?php echo $statusClass($stats['live_auto_refresh']); ?>"><span class="fa fa-refresh" aria-hidden="true"></span> Auto-Refresh <?php echo $stats['live_auto_refresh'] ? (int) $stats['live_refresh_seconds'] . ' Sek.' : 'aus'; ?></span>
		<span class="schiebenscheeten-status <?php echo $statusClass($stats['archive_public']); ?>"><span class="fa fa-archive" aria-hidden="true"></span> Archiv <?php echo $statusText($stats['archive_public'], 'öffentlich', 'intern'); ?></span>
	</div>

	<div class="schiebenscheeten-dashboard-kpis">
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-address-book" aria-hidden="true"></span>
			<strong><?php echo $formatNumber($stats['participants']); ?></strong>
			<small>Personen · <?php echo $formatNumber((int) $stats['participants_deceased']); ?> Archiv</small>
		</div>
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-pencil" aria-hidden="true"></span>
			<strong><?php echo $formatNumber($stats['registrations']); ?></strong>
			<small>Einschreibungen Schiebenscheeten · davon <?php echo $recruitLabel($stats['recruits'] ?? 0); ?></small>
		</div>
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-euro" aria-hidden="true"></span>
			<strong><?php echo $formatMoney($moneyTotal); ?></strong>
			<small><?php echo $canViewDonations ? 'Schiebenscheeten · davon ' . $formatMoney($stats['main_donation_total']) . ' Spenden' : 'Schiebenscheeten · Beiträge'; ?></small>
		</div>
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-ticket" aria-hidden="true"></span>
			<strong><?php echo $formatNumber($stats['afterparty']); ?></strong>
			<small>Nachfeier · <?php echo $formatMoney($afterpartyTotal); ?><?php echo $canViewDonations ? '' : ' Beiträge'; ?></small>
		</div>
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-bullseye" aria-hidden="true"></span>
			<strong><?php echo $formatNumber($stats['shooting_entries']); ?></strong>
			<small>Schießlisten · <?php echo $formatNumber($stats['shootoff_active']); ?> im Umschießen</small>
		</div>
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-trophy" aria-hidden="true"></span>
			<strong><?php echo $formatNumber($stats['rottpokal_entries']); ?></strong>
			<small>Rottpokal-Schützen · <?php echo $formatNumber($stats['winners']); ?> Sieger markiert</small>
		</div>
	</div>

	<div class="schiebenscheeten-dashboard-layout">
		<div class="schiebenscheeten-dashboard-panel">
			<div class="schiebenscheeten-panel-head">
				<h2>Rotts im Überblick</h2>
				<span><?php echo $formatNumber($stats['registrations']); ?> Einschreibungen · <?php echo $recruitLabel($stats['recruits'] ?? 0); ?></span>
			</div>
			<div class="table-responsive">
				<table class="table table-striped schiebenscheeten-dashboard-table">
					<thead>
						<tr>
							<th>Rott</th>
							<th>Einschreiber</th>
							<th>Kasse</th>
							<th>Nachfeier</th>
							<th>Schießen</th>
							<th>Rottpokal</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($stats['rotts'] as $rott) : ?>
							<?php $rottMoney = (float) $rott->main_fee + (float) $rott->donation; ?>
							<tr>
								<td><strong><?php echo htmlspecialchars($rott->title, ENT_QUOTES, 'UTF-8'); ?></strong></td>
								<td><?php echo $formatNumber($rott->registrations); ?><small><?php echo $recruitLabel($rott->recruits ?? 0); ?></small></td>
								<td><?php echo $formatMoney($rottMoney); ?></td>
								<td><?php echo $formatNumber($rott->afterparty); ?></td>
								<td><?php echo $formatNumber($rott->shooting_entries); ?></td>
								<td><?php echo $formatNumber($rott->rottpokal_shooters); ?> / 6 · <?php echo number_format((float) $rott->rottpokal_score, 1, ',', '.'); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="schiebenscheeten-dashboard-panel">
			<div class="schiebenscheeten-panel-head">
				<h2>Wettbewerbe und Live</h2>
				<span><?php echo $formatNumber($stats['live_approved']); ?> freigegeben</span>
			</div>
			<div class="table-responsive">
				<table class="table table-striped schiebenscheeten-dashboard-table">
					<thead>
						<tr>
							<th>Wettbewerb</th>
							<th>Einschr.</th>
							<th>Schießen</th>
							<th>12</th>
							<th>Umsch.</th>
							<th>Live</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($stats['competitions'] as $competition) : ?>
							<tr>
								<td><strong><?php echo htmlspecialchars($competition->short_title ?: $competition->title, ENT_QUOTES, 'UTF-8'); ?></strong></td>
								<td><?php echo $formatNumber($competition->registrations); ?></td>
								<td><?php echo $formatNumber($competition->shooting_entries); ?></td>
								<td><?php echo $formatNumber($competition->twelves); ?></td>
								<td><?php echo $formatNumber($competition->shootoff); ?></td>
								<td><span class="schiebenscheeten-live-state is-<?php echo htmlspecialchars($competition->live_mode, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($competition->live_mode, ENT_QUOTES, 'UTF-8'); ?></span></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>

		<aside class="schiebenscheeten-dashboard-stack">
			<div class="schiebenscheeten-dashboard-panel">
				<h2>Letzte Einschreibungen</h2>
				<?php if ($stats['recent_registrations']) : ?>
					<ul class="schiebenscheeten-activity-list">
						<?php foreach ($stats['recent_registrations'] as $item) : ?>
							<li>
								<strong><?php echo htmlspecialchars($item->lastname . ', ' . $item->firstname, ENT_QUOTES, 'UTF-8'); ?></strong>
								<span><?php echo htmlspecialchars($item->rott_title . ' · ' . $item->competition_code, ENT_QUOTES, 'UTF-8'); ?> · <?php echo DateTimeService::format($item->created, 'd.m. H:i'); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="schiebenscheeten-muted">Für dieses Jahr sind noch keine Einschreibungen vorhanden.</p>
				<?php endif; ?>
			</div>

			<div class="schiebenscheeten-dashboard-panel">
				<h2>Letzte Änderungen</h2>
				<?php if ($stats['recent_activity']) : ?>
					<ul class="schiebenscheeten-activity-list">
						<?php foreach ($stats['recent_activity'] as $item) : ?>
							<li>
								<strong><?php echo htmlspecialchars($item->action, ENT_QUOTES, 'UTF-8'); ?></strong>
								<span><?php echo htmlspecialchars($item->entity_type . ' · ' . ($item->user_name ?: 'System'), ENT_QUOTES, 'UTF-8'); ?> · <?php echo DateTimeService::format($item->created, 'd.m. H:i'); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="schiebenscheeten-muted">Noch keine protokollierten Änderungen.</p>
				<?php endif; ?>
			</div>
		</aside>
	</div>
</section>
