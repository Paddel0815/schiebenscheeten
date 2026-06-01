<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Administrator\Service\DateTimeService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

$model = $this->getModel();
$formatJson = static function (?string $json): string {
	if (!$json) {
		return '-';
	}

	$value = json_decode($json);

	if (json_last_error() !== JSON_ERROR_NONE) {
		return $json;
	}

	return (string) json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
};
$formatDate = static fn($date): string => DateTimeService::format($date, 'd.m.Y H:i');
$dashboardUrl = Route::_('index.php?option=com_schiebenscheeten&view=dashboard');
?>
<section class="schiebenscheeten-dashboard schiebenscheeten-admin-page schiebenscheeten-audit-admin">
	<header class="schiebenscheeten-dashboard__header schiebenscheeten-admin-hero">
		<div>
			<p class="schiebenscheeten-dashboard__eyebrow">Administration</p>
			<h1>Änderungen</h1>
			<p>Änderungen nachvollziehen und einfache Korrekturen widerrufen.</p>
		</div>
		<div class="schiebenscheeten-dashboard__actions">
			<a class="btn btn-secondary" href="<?php echo $dashboardUrl; ?>"><span class="fa fa-dashboard" aria-hidden="true"></span> Übersicht</a>
		</div>
	</header>

	<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=audit'); ?>" method="get" class="schiebenscheeten-dashboard-panel schiebenscheeten-audit-filter">
		<input type="hidden" name="option" value="com_schiebenscheeten">
		<input type="hidden" name="view" value="audit">
		<div class="schiebenscheeten-field-grid">
			<label>
				<span>Suche</span>
				<input class="form-control" type="search" name="filter_search" value="<?php echo htmlspecialchars((string) $this->state->search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Name, Bereich, Aktion">
			</label>
			<label>
				<span>Bereich</span>
				<select class="form-select" name="filter_entity">
					<option value="">Alle Bereiche</option>
					<?php foreach ($this->entities as $entity) : ?>
						<option value="<?php echo htmlspecialchars((string) $entity, ENT_QUOTES, 'UTF-8'); ?>" <?php echo (string) $this->state->entity === (string) $entity ? 'selected' : ''; ?>>
							<?php echo htmlspecialchars((string) $entity, ENT_QUOTES, 'UTF-8'); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>
				<span>Festjahr</span>
				<select class="form-select" name="filter_event_year">
					<option value="0">Alle Jahre</option>
					<?php foreach ($this->events as $eventYear) : ?>
						<option value="<?php echo (int) $eventYear; ?>" <?php echo (int) $this->state->event_year === (int) $eventYear ? 'selected' : ''; ?>>
							<?php echo (int) $eventYear > 9000 ? 'Testbestand ' . ((int) $eventYear - 9000) : (int) $eventYear; ?>
						</option>
					<?php endforeach; ?>
				</select>
			</label>
		</div>
		<div class="schiebenscheeten-form-actions">
			<button class="btn btn-primary" type="submit"><span class="fa fa-search" aria-hidden="true"></span> Filtern</button>
			<a class="btn btn-secondary" href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=audit&filter_search=&filter_entity=&filter_event_year=0'); ?>"><span class="fa fa-times" aria-hidden="true"></span> Zurücksetzen</a>
		</div>
	</form>

	<div class="schiebenscheeten-dashboard-panel">
		<div class="schiebenscheeten-panel-head">
			<div>
				<h2>Protokoll</h2>
				<span><?php echo count($this->items); ?> letzte Änderungen</span>
			</div>
		</div>
		<?php if ($this->items) : ?>
			<div class="table-responsive">
				<table class="table table-striped schiebenscheeten-dashboard-table schiebenscheeten-audit-table">
					<thead>
						<tr>
							<th>Zeit</th>
							<th>Benutzer</th>
							<th>Jahr</th>
							<th>Änderung</th>
							<th>Details</th>
							<th>Status</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($this->items as $item) : ?>
							<?php
							$canRevert = $model->canRevert($item);
							$yearLabel = $item->event_year ? ((int) $item->event_year > 9000 ? 'Test ' . ((int) $item->event_year - 9000) : (string) (int) $item->event_year) : '-';
							?>
							<tr>
								<td><?php echo $formatDate($item->created); ?></td>
								<td><?php echo htmlspecialchars((string) ($item->user_name ?: 'System'), ENT_QUOTES, 'UTF-8'); ?></td>
								<td><?php echo htmlspecialchars($yearLabel, ENT_QUOTES, 'UTF-8'); ?></td>
								<td><strong><?php echo htmlspecialchars($model->label($item), ENT_QUOTES, 'UTF-8'); ?></strong></td>
								<td>
									<details class="schiebenscheeten-audit-details">
										<summary>anzeigen</summary>
										<div>
											<h3>Vorher</h3>
											<pre><?php echo htmlspecialchars($model->formatJsonForDisplay($item->before_json ?? null), ENT_QUOTES, 'UTF-8'); ?></pre>
											<h3>Nachher</h3>
											<pre><?php echo htmlspecialchars($model->formatJsonForDisplay($item->after_json ?? null), ENT_QUOTES, 'UTF-8'); ?></pre>
										</div>
									</details>
								</td>
								<td>
									<?php if (!empty($item->reverted)) : ?>
										<span class="schiebenscheeten-status is-muted"><span class="fa fa-undo" aria-hidden="true"></span> widerrufen</span>
										<small><?php echo $formatDate($item->reverted); ?> · <?php echo htmlspecialchars((string) ($item->reverted_user_name ?: 'System'), ENT_QUOTES, 'UTF-8'); ?></small>
									<?php elseif ((string) $item->action === 'revert') : ?>
										<span class="schiebenscheeten-status is-ok"><span class="fa fa-check" aria-hidden="true"></span> Widerruf</span>
									<?php else : ?>
										<span class="schiebenscheeten-status is-ok"><span class="fa fa-check" aria-hidden="true"></span> aktiv</span>
									<?php endif; ?>
								</td>
								<td>
									<?php if ($canRevert) : ?>
										<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=audit.revert'); ?>" method="post" onsubmit="return confirm('Diese Änderung wirklich widerrufen?');">
											<input type="hidden" name="audit_id" value="<?php echo (int) $item->id; ?>">
											<button class="btn btn-sm btn-warning" type="submit"><span class="fa fa-undo" aria-hidden="true"></span> Widerrufen</button>
											<?php echo HTMLHelper::_('form.token'); ?>
										</form>
									<?php else : ?>
										<span class="schiebenscheeten-muted">nur Protokoll</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php else : ?>
			<p class="schiebenscheeten-muted">Noch keine protokollierten Änderungen vorhanden.</p>
		<?php endif; ?>
	</div>
</section>
