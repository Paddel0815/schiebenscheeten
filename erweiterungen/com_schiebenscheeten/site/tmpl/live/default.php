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
<section class="schiebenscheeten-app schiebenscheeten-registration schiebenscheeten-live-public">
	<header class="schiebenscheeten-registration-hero schiebenscheeten-live__header">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow">Live</p>
			<h1><?php echo Text::_('COM_SCHIEBENSCHEETEN_LIVE_PUBLIC_TITLE'); ?></h1>
			<p><?php echo htmlspecialchars((string) ($competition->title ?? $data['competition_code']), ENT_QUOTES, 'UTF-8'); ?> · <?php echo $eventYearLabel; ?> <?php echo $isTestEvent ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?></p>
		</div>
		<div class="schiebenscheeten-rott-context">
			<span>Aktualisierung</span>
			<strong><?php echo Text::_($data['refresh_enabled'] ? 'COM_SCHIEBENSCHEETEN_LIVE_REFRESH_ON' : 'COM_SCHIEBENSCHEETEN_LIVE_REFRESH_OFF'); ?></strong>
		</div>
	</header>
	<?php if (!$data['visible']) : ?>
		<div class="schiebenscheeten-registration-empty">
			<span class="fa fa-eye-slash" aria-hidden="true"></span>
			<h2><?php echo Text::_('COM_SCHIEBENSCHEETEN_LIVE_HIDDEN'); ?></h2>
		</div>
	<?php else : ?>
		<div class="schiebenscheeten-live-grid">
			<?php foreach ($data['items'] as $item) : ?>
				<article class="schiebenscheeten-live-card <?php echo $item->winner ? 'is-winner' : ''; ?>">
					<div>
						<h2><?php echo htmlspecialchars($item->firstname . ' ' . $item->lastname, ENT_QUOTES, 'UTF-8'); ?></h2>
						<p><?php echo htmlspecialchars($item->rott_title, ENT_QUOTES, 'UTF-8'); ?></p>
					</div>
					<dl>
						<dt><?php echo Text::_('COM_SCHIEBENSCHEETEN_MAIN_SHOTS'); ?></dt>
						<dd><?php echo htmlspecialchars((string) ($item->main_values ?: '-'), ENT_QUOTES, 'UTF-8'); ?></dd>
						<dt><?php echo Text::_('COM_SCHIEBENSCHEETEN_SHOOT_OFF'); ?></dt>
						<dd><?php echo htmlspecialchars((string) ($item->shootoff_values ?: '-'), ENT_QUOTES, 'UTF-8'); ?></dd>
						<dt><?php echo Text::_('COM_SCHIEBENSCHEETEN_STATUS'); ?></dt>
						<dd><?php echo $item->winner ? 'Sieger' : ($item->shootoff_active ? 'Umschießen' : ($item->main_has_twelve ? '12 getroffen' : 'geschossen')); ?></dd>
					</dl>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
