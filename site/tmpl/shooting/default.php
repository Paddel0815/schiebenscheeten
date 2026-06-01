<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$data = $this->data;
$eventYearLabel = (int) ($data['event']->calendar_year ?: $data['event']->event_year);
$isTestEvent = (($data['event']->operation_mode ?? '') === 'test');
$itemId = RouteService::itemId();
$itemIdQuery = RouteService::itemIdQuery($itemId);
$startUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=start' . $itemIdQuery);
$competitionTitle = $data['competition_code'];
$approved = 0;
$twelves = 0;
$shootoff = 0;

foreach ($data['competitions'] as $competition) {
	if ((string) $competition->code === (string) $data['competition_code']) {
		$competitionTitle = (string) ($competition->title ?: $competition->code);
		break;
	}
}

foreach ($data['entries'] as $entry) {
	$approved += !empty($entry->live_approved) ? 1 : 0;
	$twelves += !empty($entry->main_has_twelve) ? 1 : 0;
	$shootoff += !empty($entry->shootoff_active) ? 1 : 0;
}
?>
<section class="schiebenscheeten-app schiebenscheeten-registration schiebenscheeten-shooting-workspace">
	<header class="schiebenscheeten-registration-hero">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow">Schießstand</p>
			<h1><?php echo Text::_('COM_SCHIEBENSCHEETEN_SHOOTING_TITLE'); ?></h1>
			<p>Schiebenscheeten <?php echo $eventYearLabel; ?> <?php echo $isTestEvent ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?></p>
		</div>
		<div class="schiebenscheeten-rott-context">
			<span>Wettbewerb</span>
			<strong><?php echo htmlspecialchars($competitionTitle, ENT_QUOTES, 'UTF-8'); ?></strong>
		</div>
	</header>

	<div class="schiebenscheeten-registration-toolbar">
		<a class="btn btn-secondary" href="<?php echo $startUrl; ?>"><span class="fa fa-home" aria-hidden="true"></span> Startseite</a>
		<form action="<?php echo Route::_('index.php'); ?>" method="get" class="schiebenscheeten-inline-form schiebenscheeten-compact-filter">
			<input type="hidden" name="option" value="com_schiebenscheeten">
			<input type="hidden" name="view" value="shooting">
			<?php if ($itemId > 0) : ?><input type="hidden" name="Itemid" value="<?php echo $itemId; ?>"><?php endif; ?>
			<label>Wettbewerb
				<select name="competition_code">
					<?php foreach ($data['competitions'] as $competition) : ?>
						<option value="<?php echo htmlspecialchars($competition->code, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $competition->code === $data['competition_code'] ? 'selected' : ''; ?>>
							<?php echo htmlspecialchars($competition->title, ENT_QUOTES, 'UTF-8'); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</label>
			<button class="btn btn-primary" type="submit"><span class="fa fa-list" aria-hidden="true"></span> Anzeigen</button>
		</form>
		<a class="btn btn-secondary" href="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&view=live&competition_code=' . urlencode((string) $data['competition_code']) . '&layout=monitor' . $itemIdQuery); ?>">
			<span class="fa fa-television" aria-hidden="true"></span> Monitor
		</a>
	</div>

	<div class="schiebenscheeten-summary-grid">
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-users" aria-hidden="true"></span>
			<strong><?php echo count($data['entries']); ?></strong>
			<small>Starter</small>
		</div>
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-bullseye" aria-hidden="true"></span>
			<strong><?php echo $twelves; ?></strong>
			<small>mit 12</small>
		</div>
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-refresh" aria-hidden="true"></span>
			<strong><?php echo $shootoff; ?></strong>
			<small>im Umschießen</small>
		</div>
		<div class="schiebenscheeten-kpi">
			<span class="fa fa-eye" aria-hidden="true"></span>
			<strong><?php echo $approved; ?></strong>
			<small>Live freigegeben</small>
		</div>
	</div>

	<div class="schiebenscheeten-registration-table-panel">
		<div class="schiebenscheeten-panel-head">
			<h2><?php echo htmlspecialchars($competitionTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
			<span>Schüsse direkt in der Zeile erfassen</span>
		</div>
		<div class="schiebenscheeten-registration-table-wrap">
			<table class="table table-striped schiebenscheeten-registration-table schiebenscheeten-shooting-table">
				<thead>
					<tr>
						<th>Name</th>
						<th>Rott</th>
						<th>Schüsse</th>
						<th>Live</th>
						<th>Erfassen</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($data['entries'] as $entry) : ?>
						<tr>
							<td class="schiebenscheeten-shooter-name"><?php echo htmlspecialchars($entry->lastname . ', ' . $entry->firstname, ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?php echo htmlspecialchars($entry->rott_title, ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?php echo htmlspecialchars((string) $entry->shot_summary, ENT_QUOTES, 'UTF-8'); ?></td>
							<td>
								<?php if ($data['can_publish_live']) : ?>
									<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=shooting.approveLive' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-inline-form">
										<input type="hidden" name="entry_id" value="<?php echo (int) $entry->id; ?>">
										<input type="hidden" name="competition_code" value="<?php echo htmlspecialchars($data['competition_code'], ENT_QUOTES, 'UTF-8'); ?>">
										<label class="schiebenscheeten-checkbox"><input type="checkbox" name="live_approved" value="1" <?php echo $entry->live_approved ? 'checked' : ''; ?>> Freigeben</label>
										<button class="btn btn-secondary" type="submit"><span class="fa fa-eye" aria-hidden="true"></span> Live</button>
										<?php echo HTMLHelper::_('form.token'); ?>
									</form>
								<?php else : ?>
									<?php echo $entry->live_approved ? 'freigegeben' : '-'; ?>
								<?php endif; ?>
							</td>
							<td>
								<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=shooting.saveShot' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-shot-form">
									<input type="hidden" name="entry_id" value="<?php echo (int) $entry->id; ?>">
									<input type="hidden" name="competition_code" value="<?php echo htmlspecialchars($data['competition_code'], ENT_QUOTES, 'UTF-8'); ?>">
									<select name="round_type" aria-label="Runde">
										<option value="main">Normal</option>
										<option value="shootoff">Umschießen</option>
									</select>
									<input name="round_no" type="number" min="1" value="1" aria-label="Runde">
									<input name="shot_no" type="number" min="1" value="1" aria-label="Schuss">
									<input name="value" type="number" step="0.1" min="0" max="12" aria-label="Wert" inputmode="decimal">
									<label class="schiebenscheeten-checkbox"><input type="checkbox" name="is_twelve" value="1"> 12</label>
									<button class="btn btn-success" type="submit"><span class="fa fa-bullseye" aria-hidden="true"></span> <?php echo Text::_('COM_SCHIEBENSCHEETEN_SAVE'); ?></button>
									<?php echo HTMLHelper::_('form.token'); ?>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
