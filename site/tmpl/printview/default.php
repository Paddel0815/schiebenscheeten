<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$data = $this->data;
$totals = $data['totals'];
$eventYearLabel = (int) ($data['event']->calendar_year ?: $data['event']->event_year);
$isTestEvent = (($data['event']->operation_mode ?? '') === 'test');
$isShootingList = $data['type'] === 'shooting';
$isCashList = $data['type'] === 'cash' || $data['type'] === 'afterparty_cash';
$showDonationColumn = !empty($data['show_donation_column']);
$printModeClass = $isShootingList ? 'schiebenscheeten-print--shooting' : ($isCashList ? 'schiebenscheeten-print--cash' : 'schiebenscheeten-print--registrations');
$competition = $data['competition'] ?? null;
$typeLabel = match ($data['type']) {
	'cash' => 'Kassenliste Einschreiben',
	'afterparty' => 'Nachfeier Ausmarschliste',
	'afterparty_cash' => 'Nachfeier Kassenliste',
	'shooting' => 'Schießliste - ' . (string) ($competition->title ?? $data['competition_code']),
	default => 'Komplette Ausmarschliste',
};
$scenarioLinks = [
	['label' => 'Ausmarschliste', 'type' => 'registrations', 'competition_code' => ''],
	['label' => 'Kassenliste', 'type' => 'cash', 'competition_code' => ''],
	['label' => 'Nachfeier', 'type' => 'afterparty', 'competition_code' => ''],
	['label' => 'Kasse Nachfeier', 'type' => 'afterparty_cash', 'competition_code' => ''],
	['label' => 'Königspokal', 'type' => 'shooting', 'competition_code' => '2'],
	['label' => 'Kaiserpokal', 'type' => 'shooting', 'competition_code' => '1'],
	['label' => 'U21', 'type' => 'shooting', 'competition_code' => '4'],
	['label' => 'Gastpokal', 'type' => 'shooting', 'competition_code' => '3'],
];
$itemId = RouteService::itemId();
$itemIdQuery = RouteService::itemIdQuery($itemId);
$startUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=start' . $itemIdQuery);
$printUri = clone Uri::getInstance();
$printUri->setVar('autoprint', '1');
$printUri->setVar('tmpl', 'component');
$printUrl = $printUri->toString();
$autoPrint = !empty($data['autoprint']);
$logoUrl = Uri::root(true) . '/media/com_schiebenscheeten/images/Fahne1.jpg';
$rottQuery = (int) ($data['rott_id'] ?? 0) > 0 ? '&rott_id=' . (int) $data['rott_id'] : '';
$cashRottQuery = (int) ($data['rott_id'] ?? 0) > 0 ? '&rott_id=' . (int) $data['rott_id'] : '';
?>
<section class="schiebenscheeten-print <?php echo $printModeClass; ?><?php echo $showDonationColumn ? ' schiebenscheeten-print--with-donation' : ' schiebenscheeten-print--without-donation'; ?><?php echo $autoPrint ? ' schiebenscheeten-print--autoprint' : ''; ?>">
	<?php if (!$autoPrint) : ?>
		<div class="schiebenscheeten-print__toolbar">
			<a class="btn btn-secondary" href="<?php echo $startUrl; ?>"><span class="fa fa-home" aria-hidden="true"></span> Startseite</a>
			<nav class="schiebenscheeten-print__scenarios" aria-label="Drucklisten">
					<?php foreach ($scenarioLinks as $link) : ?>
					<?php if (($link['type'] === 'cash' || $link['type'] === 'afterparty_cash') && (empty($data['can_print_money']) || $cashRottQuery === '')) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<?php $active = $data['type'] === $link['type'] && (string) $data['competition_code'] === (string) $link['competition_code']; ?>
					<?php $linkRottQuery = ($link['type'] === 'cash' || $link['type'] === 'afterparty_cash') ? $cashRottQuery : $rottQuery; ?>
					<a class="btn btn-sm <?php echo $active ? 'btn-primary' : 'btn-secondary'; ?>" href="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&view=printview&type=' . $link['type'] . ($link['competition_code'] !== '' ? '&competition_code=' . $link['competition_code'] : '') . $linkRottQuery . $itemIdQuery); ?>">
						<span class="fa <?php echo $link['type'] === 'shooting' ? 'fa-bullseye' : (($link['type'] === 'cash' || $link['type'] === 'afterparty_cash') ? 'fa-eur' : 'fa-list'); ?>" aria-hidden="true"></span>
						<?php echo htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8'); ?>
					</a>
				<?php endforeach; ?>
			</nav>
			<a class="btn btn-primary" href="<?php echo htmlspecialchars($printUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener"><span class="fa fa-print" aria-hidden="true"></span> Liste neu erzeugen und drucken</a>
		</div>
		<header class="schiebenscheeten-print__header schiebenscheeten-print__screen-header">
			<img src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Fahne">
			<div class="schiebenscheeten-print__title">
				<p>Harpstedter Bürgerschützen von 1509</p>
				<h1><?php echo htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8'); ?> <?php echo $eventYearLabel; ?><?php echo $isTestEvent ? ' · TEST' : ''; ?></h1>
			</div>
		</header>
	<?php endif; ?>

	<?php if ($isShootingList) : ?>
		<table class="schiebenscheeten-print-table schiebenscheeten-print-table--shooting">
			<colgroup>
				<col class="schiebenscheeten-print-col-number">
				<col class="schiebenscheeten-print-col-name">
				<col class="schiebenscheeten-print-col-rott">
				<col class="schiebenscheeten-print-col-shot">
				<col class="schiebenscheeten-print-col-shot">
				<col class="schiebenscheeten-print-col-shot">
				<col class="schiebenscheeten-print-col-shot">
				<col class="schiebenscheeten-print-col-shot">
				<col class="schiebenscheeten-print-col-shot">
				<col class="schiebenscheeten-print-col-note">
			</colgroup>
			<thead>
				<tr class="schiebenscheeten-print-repeat-head">
					<th colspan="10">
						<div class="schiebenscheeten-print__header">
							<img src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Fahne">
							<div class="schiebenscheeten-print__title">
								<p>Harpstedter Bürgerschützen von 1509</p>
								<h1><?php echo htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8'); ?> <?php echo $eventYearLabel; ?><?php echo $isTestEvent ? ' · TEST' : ''; ?></h1>
							</div>
						</div>
					</th>
				</tr>
				<tr>
					<th>Nr.</th>
					<th>Name</th>
					<th>Rott</th>
					<th>1</th>
					<th>2</th>
					<th>3</th>
					<th>U1</th>
					<th>U2</th>
					<th>U3</th>
					<th>Bemerkung</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($data['items'] as $index => $item) : ?>
					<tr>
						<td><?php echo $index + 1; ?></td>
						<td><?php echo htmlspecialchars($item->lastname . ', ' . $item->firstname, ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($item->rott_title, ENT_QUOTES, 'UTF-8'); ?></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php elseif ($isCashList) : ?>
		<table class="schiebenscheeten-print-table">
			<colgroup>
				<col class="schiebenscheeten-print-col-number">
				<col class="schiebenscheeten-print-col-name">
				<col class="schiebenscheeten-print-col-firstname">
				<col class="schiebenscheeten-print-col-rott">
				<col class="schiebenscheeten-print-col-money">
				<?php if ($showDonationColumn) : ?><col class="schiebenscheeten-print-col-money"><?php endif; ?>
				<col class="schiebenscheeten-print-col-money">
			</colgroup>
			<thead>
				<tr class="schiebenscheeten-print-repeat-head">
					<th colspan="<?php echo $showDonationColumn ? 7 : 6; ?>">
						<div class="schiebenscheeten-print__header">
							<img src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Fahne">
							<div class="schiebenscheeten-print__title">
								<p>Harpstedter Bürgerschützen von 1509</p>
								<h1><?php echo htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8'); ?> <?php echo $eventYearLabel; ?><?php echo $isTestEvent ? ' · TEST' : ''; ?></h1>
							</div>
						</div>
					</th>
				</tr>
				<tr>
					<th>Nr.</th>
					<th>Nachname</th>
					<th>Vorname</th>
					<th>Rott</th>
					<th>Beitrag</th>
					<?php if ($showDonationColumn) : ?><th>Spende</th><?php endif; ?>
					<th>Summe</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($data['items'] as $index => $item) : ?>
					<tr>
						<td><?php echo $index + 1; ?></td>
						<td><?php echo htmlspecialchars($item->lastname, ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($item->firstname, ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($item->rott_title, ENT_QUOTES, 'UTF-8'); ?></td>
						<?php $itemFee = (float) ($data['type'] === 'afterparty_cash' ? ($item->amount ?? 0) : ($item->main_fee ?? 0)); ?>
						<td><?php echo number_format($itemFee, 2, ',', '.'); ?> €</td>
						<?php if ($showDonationColumn) : ?>
							<td><?php echo $item->donation_amount === null ? '-' : number_format((float) $item->donation_amount, 2, ',', '.') . ' €'; ?></td>
						<?php endif; ?>
						<td><?php echo number_format($itemFee + (float) ($item->donation_amount ?? 0), 2, ',', '.'); ?> €</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot>
				<tr>
					<th colspan="4">Gesamt</th>
					<th><?php echo number_format((float) $totals->amount_total, 2, ',', '.'); ?> €</th>
					<?php if ($showDonationColumn) : ?><th><?php echo number_format((float) $totals->donation_total, 2, ',', '.'); ?> €</th><?php endif; ?>
					<th><?php echo number_format((float) $totals->amount_total + (float) $totals->donation_total, 2, ',', '.'); ?> €</th>
				</tr>
			</tfoot>
		</table>
	<?php else : ?>
		<table class="schiebenscheeten-print-table">
			<colgroup>
				<col class="schiebenscheeten-print-col-number">
				<col class="schiebenscheeten-print-col-name">
				<col class="schiebenscheeten-print-col-firstname">
				<col class="schiebenscheeten-print-col-rott">
			</colgroup>
			<thead>
				<tr class="schiebenscheeten-print-repeat-head">
					<th colspan="4">
						<div class="schiebenscheeten-print__header">
							<img src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Fahne">
							<div class="schiebenscheeten-print__title">
								<p>Harpstedter Bürgerschützen von 1509</p>
								<h1><?php echo htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8'); ?> <?php echo $eventYearLabel; ?><?php echo $isTestEvent ? ' · TEST' : ''; ?></h1>
							</div>
						</div>
					</th>
				</tr>
				<tr>
					<th>Nr.</th>
					<th>Nachname</th>
					<th>Vorname</th>
					<th>Rott</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($data['items'] as $index => $item) : ?>
					<tr>
						<td><?php echo $index + 1; ?></td>
						<td><?php echo htmlspecialchars($item->lastname, ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($item->firstname, ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($item->rott_title, ENT_QUOTES, 'UTF-8'); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<footer class="schiebenscheeten-print__footer">
		<span><?php echo htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8'); ?></span>
		<span><?php echo $eventYearLabel; ?></span>
		<span><?php echo (int) $totals->count_items; ?> Einträge</span>
	</footer>
</section>
<?php if ($autoPrint) : ?>
	<script>
		document.documentElement.classList.add('schiebenscheeten-print-document');
		window.addEventListener('load', function () {
			window.print();
		});
	</script>
<?php endif; ?>
