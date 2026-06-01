<?php

defined('_JEXEC') or die;

use Joomla\CMS\Uri\Uri;

$data = $this->data;
$logoUrl = Uri::root(true) . '/media/com_schiebenscheeten/images/Fahne1.jpg';
$eventYearLabel = $data['event'] ? (int) ($data['event']->calendar_year ?: $data['event']->event_year) : '';
$isTestEvent = $data['event'] ? (($data['event']->operation_mode ?? '') === 'test') : false;

?>
<!DOCTYPE html>
<html lang="de">
<head>
	<meta charset="utf-8">
	<title>Offizierskorps Drucken</title>
	<link rel="stylesheet" href="<?php echo Uri::root(true); ?>/media/com_schiebenscheeten/css/app.css?v=0.1.50">
	<style>
		body { background: #fff; color: #000; padding: 20px; }
		.schiebenscheeten-print { max-width: 1000px; margin: 0 auto; }
	</style>
</head>
<body>
<section class="schiebenscheeten-print schiebenscheeten-print--registrations schiebenscheeten-print--autoprint">
	<h2>Offizierskorps</h2>
	<table class="schiebenscheeten-print-table">
		<colgroup>
			<col style="width: 10%;">
			<col style="width: 40%;">
			<col style="width: 20%;">
			<col style="width: 30%;">
		</colgroup>
		<thead>
			<tr class="schiebenscheeten-print-repeat-head">
				<th colspan="4">
					<div class="schiebenscheeten-print__header">
						<img src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Fahne">
						<div class="schiebenscheeten-print__title">
							<p>Harpstedter Bürgerschützen von 1509</p>
							<h1>Offizierskorps <?php echo $eventYearLabel; ?><?php echo $isTestEvent ? ' · TEST' : ''; ?></h1>
						</div>
					</div>
				</th>
			</tr>
			<tr>
				<th>Rangfolge</th>
				<th>Name</th>
				<th>Rott</th>
				<th>Rang</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($data['officers'] as $officer) : ?>
				<tr>
					<td><?php echo (int) $officer->officer_order; ?></td>
					<td><?php echo htmlspecialchars($officer->lastname . ', ' . $officer->firstname, ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars($officer->rott_title, ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars($officer->officer_rank_title, ENT_QUOTES, 'UTF-8'); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<h2 style="margin-top: 40px;">Korporalschaft</h2>
	<table class="schiebenscheeten-print-table">
		<colgroup>
			<col style="width: 20%;">
			<col style="width: 80%;">
		</colgroup>
		<thead>
			<tr>
				<th>Rott</th>
				<th>Name</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($data['corporals'] as $corporal) : ?>
				<tr>
					<td><?php echo htmlspecialchars($corporal->rott_title, ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars($corporal->lastname . ', ' . $corporal->firstname, ENT_QUOTES, 'UTF-8'); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</section>
<script>
	window.onload = function() {
		window.print();
	};
</script>
</body>
</html>
