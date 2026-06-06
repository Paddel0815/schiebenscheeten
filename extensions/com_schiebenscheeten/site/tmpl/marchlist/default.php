<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\DateTimeService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Harpstedt\Component\Schiebenscheeten\Site\Service\RankService;

$data = $this->data;
$items = $data['items'];
$year = (int) $data['year'];
$rottId = (int) $data['rott_id'];
$rotts = $data['rotts'];
$canSelectRott = (bool) ($data['can_select_rott'] ?? $data['can_all']);
$includeArchive = (bool) $data['include_archive'];
$itemId = RouteService::itemId();
$itemIdQuery = RouteService::itemIdQuery($itemId);
$startUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=start' . $itemIdQuery);
$rottTitle = $rottId > 0 && isset($rotts[$rottId]) ? (string) $rotts[$rottId]->title : 'Alle Rotts';
$statusLabels = [
	'B' => 'Bürgerschütze',
	'K' => 'Korporal',
	'O' => 'Offizier',
];
$sourceLabels = [
	'excel_x' => 'Excel',
	'registration' => 'Einschreibung',
	'manual' => 'Manuell',
];
?>
<section class="schiebenscheeten-app schiebenscheeten-registration schiebenscheeten-marchlist">
	<header class="schiebenscheeten-registration-hero">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow">Historische Rottliste</p>
			<h1><?php echo htmlspecialchars('Ausmarschliste ' . $year, ENT_QUOTES, 'UTF-8'); ?></h1>
			<p><?php echo htmlspecialchars($rottTitle, ENT_QUOTES, 'UTF-8'); ?> · Stand <?php echo htmlspecialchars((string) ($data['loaded_at_label'] ?? DateTimeService::format($data['loaded_at'], 'd.m.Y H:i')), ENT_QUOTES, 'UTF-8'); ?></p>
		</div>
		<div class="schiebenscheeten-hero-stats schiebenscheeten-hero-stats--compact">
			<div class="schiebenscheeten-hero-current">
				<span>Personen</span>
				<strong><?php echo (int) $data['totals']->people; ?></strong>
				<em><?php echo htmlspecialchars($rottTitle, ENT_QUOTES, 'UTF-8'); ?></em>
			</div>
			<div class="schiebenscheeten-hero-total">
				<span>Jahr</span>
				<strong><?php echo $year; ?></strong>
			</div>
		</div>
	</header>

	<div class="schiebenscheeten-registration-toolbar schiebenscheeten-list-toolbar">
		<a class="btn btn-secondary" href="<?php echo $startUrl; ?>"><span class="fa fa-home" aria-hidden="true"></span> Startseite</a>
		<form action="<?php echo Route::_('index.php'); ?>" method="get" class="schiebenscheeten-inline-form schiebenscheeten-marchlist-filter">
			<input type="hidden" name="option" value="com_schiebenscheeten">
			<input type="hidden" name="view" value="marchlist">
			<?php if ($itemId > 0) : ?><input type="hidden" name="Itemid" value="<?php echo $itemId; ?>"><?php endif; ?>
			<label>Jahr
				<select name="year">
					<?php foreach ($data['years'] as $optionYear) : ?>
						<option value="<?php echo (int) $optionYear; ?>" <?php echo (int) $optionYear === $year ? 'selected' : ''; ?>><?php echo (int) $optionYear; ?></option>
					<?php endforeach; ?>
					<?php if (!in_array($year, $data['years'], true)) : ?>
						<option value="<?php echo $year; ?>" selected><?php echo $year; ?></option>
					<?php endif; ?>
				</select>
			</label>
			<?php if ($canSelectRott) : ?>
				<label>Rott
					<select name="rott_id">
						<option value="0">Alle Rotts</option>
						<?php foreach ($rotts as $rott) : ?>
							<option value="<?php echo (int) $rott->id; ?>" <?php echo $rottId === (int) $rott->id ? 'selected' : ''; ?>><?php echo htmlspecialchars((string) $rott->title, ENT_QUOTES, 'UTF-8'); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			<?php endif; ?>
			<label>Suche
				<input name="q" value="<?php echo htmlspecialchars((string) $data['search'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Name">
			</label>
			<label class="schiebenscheeten-checkbox"><input type="checkbox" name="archive" value="1" <?php echo $includeArchive ? 'checked' : ''; ?>> Archiv</label>
			<button class="btn btn-primary schiebenscheeten-marchlist-submit" type="submit"><span class="fa fa-filter" aria-hidden="true"></span> Anzeigen</button>
		</form>
		<a class="btn btn-secondary" href="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&view=marchlist&year=' . $year . ($rottId > 0 ? '&rott_id=' . $rottId : '') . $itemIdQuery); ?>"><span class="fa fa-refresh" aria-hidden="true"></span> Neu laden</a>
	</div>

	<div class="schiebenscheeten-registration-table-panel">
		<div class="schiebenscheeten-panel-head">
			<h2><?php echo htmlspecialchars($rottTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
			<span><?php echo count($items); ?> Zeilen</span>
		</div>
		<div class="schiebenscheeten-registration-table-wrap">
			<table class="table table-striped schiebenscheeten-registration-table schiebenscheeten-marchlist-table">
				<thead>
					<tr>
						<th>Name</th>
						<th>Rott <?php echo $year; ?></th>
						<th>Aktuelles Rott</th>
						<th>Wohnort</th>
						<th>Jahrgang</th>
						<th>Ausmarschiert seit</th>
						<th>Historie</th>
						<th>Stand</th>
						<th>Quelle</th>
						<th>Einschreibung</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($items as $item) : ?>
						<?php $participantUrl = RouteService::participantEdit((int) $item->participant_id); ?>
						<tr class="<?php echo $item->is_deceased ? 'is-archive' : ''; ?>">
							<td>
								<a class="schiebenscheeten-link-strong" href="<?php echo $participantUrl; ?>"><?php echo htmlspecialchars(trim($item->firstname . ' ' . $item->lastname), ENT_QUOTES, 'UTF-8'); ?></a>
								<?php echo $item->is_deceased ? '<span class="schiebenscheeten-mode-badge">Archiv</span>' : ''; ?>
								<?php if (!empty($item->history_notes)) : ?><small><?php echo htmlspecialchars((string) $item->history_notes, ENT_QUOTES, 'UTF-8'); ?></small><?php endif; ?>
							</td>
							<td><?php echo htmlspecialchars((string) $item->history_rott_title, ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?php echo htmlspecialchars((string) ($item->current_rott_title ?: '-'), ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?php echo htmlspecialchars((string) ($item->city ?: '-'), ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?php echo htmlspecialchars((string) ($item->birth_year ?: '-'), ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?php echo htmlspecialchars((string) ($item->marched_since_year ?: '-'), ENT_QUOTES, 'UTF-8'); ?></td>
							<td><span title="<?php echo htmlspecialchars((string) $item->marched_years, ENT_QUOTES, 'UTF-8'); ?>"><?php echo (int) $item->marched_year_count; ?> Ausmärsche</span></td>
							<td><?php echo htmlspecialchars(RankService::getRankLabel($item, $data['event'] ?? null), ENT_QUOTES, 'UTF-8'); ?></td>
							<td><?php echo htmlspecialchars((string) ($sourceLabels[$item->source] ?? $item->source), ENT_QUOTES, 'UTF-8'); ?></td>
							<td>
								<?php if ($item->registration_id) : ?>
									<a href="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&view=registrationedit&id=' . (int) $item->registration_id . $itemIdQuery); ?>"><?php echo htmlspecialchars((string) ($item->competition_code ?: 'ja'), ENT_QUOTES, 'UTF-8'); ?></a>
								<?php else : ?>
									-
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
					<?php if (!$items) : ?>
						<tr><td colspan="10">Keine Ausmärsche für diese Auswahl gefunden.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
