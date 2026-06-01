<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$data = $this->data;
$competition = $data['competition'];
$eventYearLabel = $data['event'] ? (int) ($data['event']->calendar_year ?: $data['event']->event_year) : '';
$isTestEvent = $data['event'] && (($data['event']->operation_mode ?? '') === 'test');
?>
<?php if ($data['visible'] && $data['refresh_enabled']) : ?>
	<meta http-equiv="refresh" content="10">
<?php endif; ?>
<section class="schiebenscheeten-live schiebenscheeten-live--monitor">
	<header class="schiebenscheeten-live__header">
		<div>
			<h1><?php echo Text::_('COM_SCHIEBENSCHEETEN_LIVE_MONITOR_TITLE'); ?></h1>
			<p><?php echo htmlspecialchars((string) ($competition->title ?? $data['competition_code']), ENT_QUOTES, 'UTF-8'); ?> · <?php echo $eventYearLabel; ?> <?php echo $isTestEvent ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?></p>
		</div>
		<span><?php echo $data['refresh_enabled'] ? '10s' : 'Pause'; ?></span>
	</header>
	<?php if (!$data['visible']) : ?>
		<p><?php echo Text::_('COM_SCHIEBENSCHEETEN_LIVE_HIDDEN'); ?></p>
	<?php else : ?>
		<table class="schiebenscheeten-monitor-table">
			<thead>
				<tr>
					<th>Name</th>
					<th>Rott</th>
					<th><?php echo Text::_('COM_SCHIEBENSCHEETEN_MAIN_SHOTS'); ?></th>
					<th><?php echo Text::_('COM_SCHIEBENSCHEETEN_SHOOT_OFF'); ?></th>
					<th><?php echo Text::_('COM_SCHIEBENSCHEETEN_STATUS'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($data['items'] as $item) : ?>
					<tr class="<?php echo $item->winner ? 'is-winner' : ''; ?>">
						<td><?php echo htmlspecialchars($item->firstname . ' ' . $item->lastname, ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($item->rott_title, ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars((string) ($item->main_values ?: '-'), ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars((string) ($item->shootoff_values ?: '-'), ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo $item->winner ? 'Sieger' : ($item->shootoff_active ? 'Umschießen' : ($item->main_has_twelve ? '12 getroffen' : '')); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</section>
