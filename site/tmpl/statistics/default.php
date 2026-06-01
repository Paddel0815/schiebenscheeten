<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$data = $this->data;
$event = $data['event'];
$calendarYear = (int) ($data['calendar_year'] ?? 0);
$totals = $data['totals'];
$isTestEvent = !empty($data['is_test_event']);
$anniversaryTargets = [40, 50, 60, 70];
$anniversaryYear = $data['anniversary_years'][$calendarYear] ?? [
	'total' => 0,
	'by_target' => array_fill_keys($anniversaryTargets, 0),
];
$recruitLabel = static function ($count): string {
	$count = (int) $count;

	return $count === 1 ? '1 Rekrut' : $count . ' Rekruten';
};

$app = \Joomla\CMS\Factory::getApplication();
$filterYear = $app->getUserStateFromRequest('com_schiebenscheeten.statistics.event_year', 'filter_event_year', 0, 'int');
$allEvents = $data['all_events'] ?? [];
?>
<section class="schiebenscheeten-app schiebenscheeten-registration schiebenscheeten-statistics">
	<header class="schiebenscheeten-registration-hero">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow">Kennzahlen</p>
			<h1><?php echo Text::_('COM_SCHIEBENSCHEETEN_STATISTICS_TITLE'); ?></h1>
			<p>
				<?php echo $event ? 'Schiebenscheeten ' . $calendarYear : Text::_('COM_SCHIEBENSCHEETEN_ERROR_NO_ACTIVE_EVENT'); ?>
				<?php echo $isTestEvent ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?>
			</p>
		</div>
		<div class="schiebenscheeten-hero-stats schiebenscheeten-hero-stats--compact">
			<div class="schiebenscheeten-hero-current">
				<span>Öffentliche Statistik</span>
				<strong><?php echo (int) $totals->registrations; ?> Ausmarschierer</strong>
			</div>
			<div class="schiebenscheeten-hero-total">
				<span>Stand</span>
				<strong><?php echo htmlspecialchars((string) $data['loaded_at_label'], ENT_QUOTES, 'UTF-8'); ?></strong>
			</div>
		</div>
	</header>
	
	<?php if (!empty($allEvents)) : ?>
	<form action="<?php echo \Joomla\CMS\Router\Route::_('index.php?option=com_schiebenscheeten&view=statistics', false); ?>" method="post" id="filter-form" style="margin-bottom: 30px; background: white; padding: 15px; border-radius: 8px; border: 1px solid #e0e0e0; display: flex; align-items: center; gap: 15px;">
		<label for="filter_event_year" style="margin: 0; font-weight: bold;">Statistik-Jahr wechseln:</label>
		<select name="filter_event_year" id="filter_event_year" class="form-control" style="width: 250px;" onchange="document.getElementById('filter-form').submit();">
			<?php $selectedYear = $filterYear > 0 ? $filterYear : (int) $event->event_year; ?>
			<?php foreach ($allEvents as $e) : ?>
				<option value="<?php echo (int) $e->event_year; ?>" <?php echo $selectedYear === (int)$e->event_year ? 'selected' : ''; ?>>
					<?php echo (int) $e->event_year; ?>
				</option>
			<?php endforeach; ?>
		</select>
	</form>
	<?php endif; ?>

	<?php if (!$event) : ?>
		<p class="alert alert-warning"><?php echo Text::_('COM_SCHIEBENSCHEETEN_ERROR_NO_ACTIVE_EVENT'); ?></p>
	<?php else : ?>
		<div class="schiebenscheeten-summary-grid schiebenscheeten-statistics-summary">
			<div class="schiebenscheeten-kpi">
				<span class="fa fa-users" aria-hidden="true"></span>
				<strong><?php echo (int) $totals->registrations; ?></strong>
				<small>Ausmarschierer im Festjahr <?php echo $calendarYear; ?></small>
			</div>
			<div class="schiebenscheeten-kpi">
				<span class="fa fa-beer" aria-hidden="true"></span>
				<strong><?php echo (int) $totals->afterparty_registrations; ?></strong>
				<small>Nachfeier-Teilnehmer <?php echo $calendarYear; ?></small>
			</div>
			<div class="schiebenscheeten-kpi">
				<span class="fa fa-user-plus" aria-hidden="true"></span>
				<strong><?php echo (int) $totals->recruits; ?></strong>
				<small><?php echo $recruitLabel($totals->recruits); ?> mit erstem Ausmarsch <?php echo $calendarYear; ?></small>
			</div>
			<div class="schiebenscheeten-kpi">
				<span class="fa fa-star" aria-hidden="true"></span>
				<strong><?php echo (int) $totals->anniversaries; ?></strong>
				<small>Eingetragene Jubilare <?php echo $calendarYear; ?> mit aktuellem Ausmarsch</small>
			</div>
		</div>

		<section class="schiebenscheeten-registration-table-panel">
			<div class="schiebenscheeten-panel-head">
				<h2><span class="fa fa-map-marker" aria-hidden="true"></span> Rotts</h2>
				<span>Ausmarsch, Nachfeier, Rekruten und Jubilare</span>
			</div>
			<div class="schiebenscheeten-statistics-rotts">
				<?php foreach ($data['rott_stats'] as $rott) : ?>
					<article class="schiebenscheeten-stat-card">
						<div class="schiebenscheeten-stat-card__head">
							<strong><?php echo htmlspecialchars((string) $rott['title'], ENT_QUOTES, 'UTF-8'); ?></strong>
							<span><?php echo (int) $rott['registrations']; ?></span>
						</div>
						<div class="schiebenscheeten-stat-lines">
							<div><span>Ausmarschierer</span><strong><?php echo (int) $rott['registrations']; ?></strong></div>
							<div><span>Nachfeier</span><strong><?php echo (int) $rott['afterparty_registrations']; ?></strong></div>
							<div><span>Rekruten</span><strong><?php echo (int) $rott['recruits']; ?></strong></div>
							<div><span>Jubilare <?php echo $calendarYear; ?></span><strong><?php echo (int) $rott['anniversaries']; ?></strong></div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<div class="schiebenscheeten-statistics-grid">
			<section class="schiebenscheeten-registration-table-panel">
				<div class="schiebenscheeten-panel-head">
					<h2><span class="fa fa-trophy" aria-hidden="true"></span> Pokale</h2>
					<span>Teilnehmer und Schießerfassung</span>
				</div>
				<div class="schiebenscheeten-stat-list">
					<?php foreach ($data['competition_stats'] as $competition) : ?>
						<div class="schiebenscheeten-stat-list-row">
							<span class="fa fa-bullseye" aria-hidden="true"></span>
							<strong><?php echo htmlspecialchars((string) $competition['title'], ENT_QUOTES, 'UTF-8'); ?></strong>
							<em><?php echo (int) $competition['participants']; ?> Teilnehmer</em>
							<small><?php echo (int) $competition['shooting_entries']; ?> erfasst</small>
						</div>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="schiebenscheeten-registration-table-panel">
				<div class="schiebenscheeten-panel-head">
					<h2><span class="fa fa-star" aria-hidden="true"></span> Jubilare <?php echo $calendarYear; ?></h2>
					<span>aus eingetragenen Jubiläumsjahren, nur mit Ausmarsch <?php echo $calendarYear; ?></span>
				</div>
				<div class="schiebenscheeten-stat-anniversary-board">
					<article class="schiebenscheeten-stat-anniversary-total">
						<span class="fa fa-star" aria-hidden="true"></span>
						<div>
							<strong><?php echo (int) $anniversaryYear['total']; ?></strong>
							<small>Jubilare im Jahr <?php echo $calendarYear; ?></small>
						</div>
					</article>
					<div class="schiebenscheeten-stat-anniversary-grid">
						<?php foreach ($anniversaryTargets as $target) : ?>
							<article class="schiebenscheeten-stat-anniversary">
								<div>
									<span><?php echo (int) $target; ?> Jahre</span>
									<strong><?php echo (int) ($anniversaryYear['by_target'][$target] ?? 0); ?></strong>
								</div>
								<p>Eingetragen für <?php echo $calendarYear; ?></p>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		</div>
	<?php endif; ?>
</section>
