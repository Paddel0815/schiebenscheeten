<?php

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$data = $this->data;
$event = $data['event'];
$eventYearLabel = (int) ($event->calendar_year ?: $event->event_year);
$isTestEvent = (($event->operation_mode ?? '') === 'test');
$editHonors = (bool) $data['can_edit_honors'];
$viewName = strtolower((string) $this->getName());
$pageTitle = (string) ($data['page_title'] ?? 'Jubiläen');
$pageEyebrow = (string) ($data['page_eyebrow'] ?? 'Jubiläumsplanung');
$anniversaryPanelTitle = (string) ($data['anniversary_panel_title'] ?? 'Jubiläumsplanung');
$anniversaryPanelSubtitle = (string) ($data['anniversary_panel_subtitle'] ?? 'alle Personen, nicht nur Eingeschriebene');
$listTitle = (string) ($data['list_title'] ?? 'Komplette Rottliste');
$nameLinks = (bool) ($data['name_links'] ?? true);
$itemId = RouteService::itemId();
$itemIdQuery = RouteService::itemIdQuery($itemId);
$startUrl = RouteService::route('index.php?option=com_schiebenscheeten&view=start' . $itemIdQuery);
$anniversaryTargets = [40, 50, 60, 70];
$targetYear = (int) ($data['target_year'] ?? ($eventYearLabel + 1));
$targetYearOptions = $data['target_year_options'] ?? [$targetYear];
$emptyAnniversaryGroups = array_fill_keys($anniversaryTargets, []);
$emptyAnniversarySummary = ['total' => 0, 'missing_source' => 0, 'by_target' => array_fill_keys($anniversaryTargets, 0)];
$anniversaries = $data['anniversaries'] ?? ['target_year' => $targetYear, 'summary' => $emptyAnniversarySummary, 'groups' => $emptyAnniversaryGroups, 'missing_source_items' => []];
$anniversarySummary = array_replace_recursive($emptyAnniversarySummary, $anniversaries['summary'] ?? []);
$anniversaryGroups = array_replace($emptyAnniversaryGroups, $anniversaries['groups'] ?? []);
$missingAnniversarySources = $anniversaries['missing_source_items'] ?? [];
$targetFields = [
	40 => 'anniversary_40',
	50 => 'anniversary_50',
	60 => 'anniversary_60',
	70 => 'anniversary_70',
];
?>
<section class="schiebenscheeten-app schiebenscheeten-registration schiebenscheeten-rott-workspace">
	<header class="schiebenscheeten-registration-hero">
		<div>
			<p class="schiebenscheeten-registration-hero__eyebrow"><?php echo htmlspecialchars($pageEyebrow, ENT_QUOTES, 'UTF-8'); ?></p>
			<h1><?php echo $pageTitle; ?></h1>
			<p>Zieljahr <?php echo $targetYear; ?> <?php echo $isTestEvent ? '<span class="schiebenscheeten-mode-badge">TEST</span>' : ''; ?></p>
		</div>
		<div class="schiebenscheeten-rott-context">
			<span>Auswahl</span>
			<strong><?php echo $data['rott_id'] && isset($data['rotts'][$data['rott_id']]) ? htmlspecialchars($data['rotts'][$data['rott_id']]->title, ENT_QUOTES, 'UTF-8') : 'Alle Rotts'; ?></strong>
		</div>
	</header>

	<form action="<?php echo Route::_('index.php'); ?>" method="get" class="schiebenscheeten-registration-toolbar schiebenscheeten-compact-filter">
		<input type="hidden" name="option" value="com_schiebenscheeten">
		<input type="hidden" name="view" value="<?php echo htmlspecialchars($viewName, ENT_QUOTES, 'UTF-8'); ?>">
		<?php if ($itemId > 0) : ?><input type="hidden" name="Itemid" value="<?php echo $itemId; ?>"><?php endif; ?>
		<a class="btn btn-secondary" href="<?php echo $startUrl; ?>"><span class="fa fa-home" aria-hidden="true"></span> Startseite</a>
		<select name="event_year">
			<?php foreach ($data['events'] as $option) : ?>
				<option value="<?php echo (int) $option->event_year; ?>" <?php echo (int) $option->event_year === (int) $event->event_year ? 'selected' : ''; ?>>
					<?php echo (int) $option->event_year; ?>
				</option>
			<?php endforeach; ?>
		</select>
		<select name="target_year" aria-label="Jubiläumsjahr">
			<?php foreach ($targetYearOptions as $yearOption) : ?>
				<option value="<?php echo (int) $yearOption; ?>" <?php echo (int) $yearOption === $targetYear ? 'selected' : ''; ?>>
					<?php echo (int) $yearOption; ?>
				</option>
			<?php endforeach; ?>
		</select>
		<?php if ($data['can_all']) : ?>
			<select name="rott_id">
				<option value="0">Alle Rotts</option>
				<?php foreach ($data['rotts'] as $rott) : ?>
					<option value="<?php echo (int) $rott->id; ?>" <?php echo (int) $data['rott_id'] === (int) $rott->id ? 'selected' : ''; ?>><?php echo htmlspecialchars($rott->title, ENT_QUOTES, 'UTF-8'); ?></option>
				<?php endforeach; ?>
			</select>
		<?php endif; ?>
		<label class="schiebenscheeten-checkbox schiebenscheeten-filter-checkbox"><input type="checkbox" name="archive" value="1" <?php echo $data['include_archive'] ? 'checked' : ''; ?>> Archiv mit Verstorbenen</label>
		<button class="btn btn-primary" type="submit"><span class="fa fa-filter" aria-hidden="true"></span> Anzeigen</button>
	</form>

	<section class="schiebenscheeten-registration-table-panel schiebenscheeten-anniversary-panel">
		<div class="schiebenscheeten-panel-head">
			<h2><?php echo htmlspecialchars($anniversaryPanelTitle, ENT_QUOTES, 'UTF-8'); ?> <?php echo $targetYear; ?></h2>
			<span><?php echo htmlspecialchars($anniversaryPanelSubtitle, ENT_QUOTES, 'UTF-8'); ?></span>
		</div>
		<div class="schiebenscheeten-anniversary-summary">
			<?php foreach ($anniversaryTargets as $target) : ?>
				<div>
					<strong><?php echo (int) ($anniversarySummary['by_target'][$target] ?? 0); ?></strong>
					<span><?php echo (int) $target; ?> Jahre seit <?php echo $targetYear - (int) $target; ?></span>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ((int) $anniversarySummary['total'] <= 0) : ?>
			<p class="schiebenscheeten-muted">Für <?php echo $targetYear; ?> wurden keine Jubiläen aus dem Feld „Ausmarschiert seit“ gefunden.</p>
		<?php else : ?>
			<div class="schiebenscheeten-anniversary-year-groups">
				<?php foreach ($anniversaryTargets as $target) : ?>
					<?php $groupItems = $anniversaryGroups[$target] ?? []; ?>
					<section class="schiebenscheeten-anniversary-year-group">
						<div class="schiebenscheeten-anniversary-year-group__head">
							<h3><?php echo (int) $target; ?> Jahre</h3>
							<span>Ausmarschiert seit <?php echo $targetYear - (int) $target; ?> · <?php echo count($groupItems); ?> Personen</span>
						</div>
						<?php if (!$groupItems) : ?>
							<p class="schiebenscheeten-muted">Keine Treffer.</p>
						<?php else : ?>
							<div class="schiebenscheeten-anniversary-list-wrap">
								<table class="table table-striped schiebenscheeten-registration-table schiebenscheeten-anniversary-list">
									<thead>
										<tr>
											<th>Name</th>
											<th>Rott</th>
											<th>Ausmarschiert seit</th>
											<th>Status</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($groupItems as $anniversary) : ?>
											<tr>
												<td>
													<?php if ($nameLinks) : ?>
														<a class="schiebenscheeten-link-strong" href="<?php echo RouteService::participantEdit((int) $anniversary->id); ?>">
															<?php echo htmlspecialchars($anniversary->lastname . ', ' . $anniversary->firstname, ENT_QUOTES, 'UTF-8'); ?>
														</a>
													<?php else : ?>
														<strong><?php echo htmlspecialchars($anniversary->lastname . ', ' . $anniversary->firstname, ENT_QUOTES, 'UTF-8'); ?></strong>
													<?php endif; ?>
												</td>
												<td><?php echo htmlspecialchars((string) ($anniversary->current_rott_title ?: '-'), ENT_QUOTES, 'UTF-8'); ?></td>
												<td><?php echo (int) $anniversary->marched_since_year; ?></td>
												<td>
													<?php if ($anniversary->anniversary_is_recorded) : ?>
														<span class="schiebenscheeten-pill is-internal">Ehrungsjahr eingetragen <?php echo (int) $anniversary->anniversary_recorded_year; ?></span>
														<?php if (!$nameLinks) : ?>
															<a class="btn btn-sm btn-secondary" href="<?php echo RouteService::participantEdit((int) $anniversary->id); ?>"><span class="fa fa-id-card-o" aria-hidden="true"></span> Personalakte</a>
														<?php endif; ?>
													<?php else : ?>
														<?php if ($editHonors) : ?>
															<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=corporal.saveHonors' . $itemIdQuery); ?>" method="post" class="schiebenscheeten-anniversary-quick-form">
																<span class="schiebenscheeten-pill is-warning">Ehrungsjahr fehlt</span>
																<input type="hidden" name="participant_id" value="<?php echo (int) $anniversary->id; ?>">
																<input type="hidden" name="rott_id" value="<?php echo (int) $data['rott_id']; ?>">
																<input type="hidden" name="event_year" value="<?php echo (int) $event->event_year; ?>">
																<input type="hidden" name="target_year" value="<?php echo $targetYear; ?>">
																<input type="hidden" name="archive" value="<?php echo $data['include_archive'] ? 1 : 0; ?>">
																<?php foreach ($targetFields as $hiddenTarget => $hiddenField) : ?>
																	<?php if ((int) $hiddenTarget === (int) $anniversary->anniversary_target) : ?>
																		<input type="hidden" name="<?php echo htmlspecialchars($hiddenField, ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo $targetYear; ?>">
																	<?php else : ?>
																		<input type="hidden" name="<?php echo htmlspecialchars($hiddenField, ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars((string) ($anniversary->{$hiddenField} ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
																	<?php endif; ?>
																<?php endforeach; ?>
																<input type="hidden" name="honors" value="<?php echo htmlspecialchars((string) ($anniversary->honors ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
																<button class="btn btn-sm btn-primary" type="submit" title="Ehrungsjahr <?php echo $targetYear; ?> eintragen"><span class="fa fa-check" aria-hidden="true"></span> Eintragen</button>
																<?php echo HTMLHelper::_('form.token'); ?>
															</form>
														<?php else : ?>
															<span class="schiebenscheeten-pill is-warning">Ehrungsjahr fehlt</span>
															<?php if (!$nameLinks) : ?>
																<a class="btn btn-sm btn-secondary" href="<?php echo RouteService::participantEdit((int) $anniversary->id); ?>"><span class="fa fa-id-card-o" aria-hidden="true"></span> Personalakte</a>
															<?php endif; ?>
														<?php endif; ?>
													<?php endif; ?>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						<?php endif; ?>
					</section>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ((int) $anniversarySummary['missing_source'] > 0) : ?>
			<details class="schiebenscheeten-anniversary-missing">
				<summary><?php echo (int) $anniversarySummary['missing_source']; ?> Personen ohne „Ausmarschiert seit“</summary>
				<div class="schiebenscheeten-anniversary-tags">
					<?php foreach (array_slice($missingAnniversarySources, 0, 40) as $missingItem) : ?>
						<em><?php echo htmlspecialchars($missingItem->lastname . ', ' . $missingItem->firstname, ENT_QUOTES, 'UTF-8'); ?></em>
					<?php endforeach; ?>
					<?php if (count($missingAnniversarySources) > 40) : ?>
						<em>+<?php echo count($missingAnniversarySources) - 40; ?> weitere</em>
					<?php endif; ?>
				</div>
			</details>
		<?php endif; ?>
	</section>

	<div class="schiebenscheeten-registration-table-panel">
		<div class="schiebenscheeten-panel-head">
			<h2><?php echo htmlspecialchars($listTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
			<span><?php echo count($data['items']); ?> Personen</span>
		</div>
		<div class="schiebenscheeten-corporal-list">
			<div class="schiebenscheeten-corporal-list__head">
				<span>Name</span>
				<span>Rott</span>
				<span>Ausmarsch</span>
				<span>Jubiläen</span>
				<span>Aktion</span>
			</div>
			<?php foreach ($data['items'] as $item) : ?>
				<?php
				$historyYears = (int) $item->historical_years;
				$anniversarySourceYear = (int) ($item->marched_since_year ?: 0);
				$currentAnniversary = 0;
				$recordedHonorYears = [];

				foreach ($anniversaryTargets as $target) {
					if ($anniversarySourceYear > 0 && $anniversarySourceYear + $target === $targetYear) {
						$currentAnniversary = $target;
						break;
					}
				}

				foreach ($targetFields as $target => $field) {
					if ((int) ($item->{$field} ?? 0) > 0) {
						$recordedHonorYears[] = $target . 'er ' . (int) $item->{$field};
					}
				}

				$rowClasses = array_filter([
					'schiebenscheeten-corporal-list-row',
					$item->is_deceased ? 'is-archive' : '',
					$currentAnniversary ? 'is-anniversary-current' : '',
				]);
				?>
				<?php if ($editHonors) : ?>
					<form action="<?php echo RouteService::route('index.php?option=com_schiebenscheeten&task=corporal.saveHonors' . $itemIdQuery); ?>" method="post" class="<?php echo htmlspecialchars(implode(' ', $rowClasses), ENT_QUOTES, 'UTF-8'); ?>">
						<input type="hidden" name="participant_id" value="<?php echo (int) $item->id; ?>">
						<input type="hidden" name="rott_id" value="<?php echo (int) $data['rott_id']; ?>">
						<input type="hidden" name="event_year" value="<?php echo (int) $event->event_year; ?>">
						<input type="hidden" name="target_year" value="<?php echo $targetYear; ?>">
						<input type="hidden" name="archive" value="<?php echo $data['include_archive'] ? 1 : 0; ?>">
						<input type="hidden" name="honors" value="<?php echo htmlspecialchars((string) $item->honors, ENT_QUOTES, 'UTF-8'); ?>">
						<div class="schiebenscheeten-corporal-list-row__name">
							<?php if ($nameLinks) : ?>
								<a class="schiebenscheeten-link-strong" href="<?php echo RouteService::participantEdit((int) $item->id); ?>">
									<?php echo htmlspecialchars($item->lastname . ', ' . $item->firstname, ENT_QUOTES, 'UTF-8'); ?>
								</a>
							<?php else : ?>
								<strong><?php echo htmlspecialchars($item->lastname . ', ' . $item->firstname, ENT_QUOTES, 'UTF-8'); ?></strong>
							<?php endif; ?>
							<?php echo $item->is_deceased ? '<span class="schiebenscheeten-mode-badge">Archiv</span>' : ''; ?>
						</div>
						<div class="schiebenscheeten-corporal-list-row__rott"><?php echo htmlspecialchars((string) $item->current_rott_title, ENT_QUOTES, 'UTF-8'); ?></div>
						<div class="schiebenscheeten-corporal-list-row__march">
							<?php if ($historyYears > 0 || $anniversarySourceYear > 0) : ?>
								<strong>seit <?php echo $anniversarySourceYear > 0 ? $anniversarySourceYear : '-'; ?></strong>
								<span title="<?php echo htmlspecialchars((string) ($item->marched_years ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
									letzter <?php echo (int) $item->last_marched_year > 0 ? (int) $item->last_marched_year : '-'; ?> · <?php echo $historyYears; ?> Ausmärsche
								</span>
							<?php else : ?>
								<strong>-</strong>
								<span>keine Historie</span>
							<?php endif; ?>
							<?php if ($currentAnniversary) : ?><span class="schiebenscheeten-pill is-warning"><?php echo $currentAnniversary; ?> Jahre <?php echo $targetYear; ?></span><?php endif; ?>
						</div>
						<div class="schiebenscheeten-corporal-list-row__honors">
							<?php foreach ($targetFields as $target => $field) : ?>
								<label><span><?php echo (int) $target; ?></span><input type="number" name="<?php echo htmlspecialchars($field, ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars((string) $item->{$field}, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Jahr"></label>
							<?php endforeach; ?>
						</div>
						<div class="schiebenscheeten-corporal-list-row__actions">
							<a class="btn btn-secondary" href="<?php echo RouteService::participantEdit((int) $item->id); ?>"><span class="fa fa-id-card-o" aria-hidden="true"></span> Personalakte</a>
							<button class="btn btn-primary schiebenscheeten-corporal-save-button" type="submit"><span class="fa fa-save" aria-hidden="true"></span> Speichern</button>
						</div>
						<?php echo HTMLHelper::_('form.token'); ?>
					</form>
				<?php else : ?>
					<div class="<?php echo htmlspecialchars(implode(' ', $rowClasses), ENT_QUOTES, 'UTF-8'); ?>">
						<div class="schiebenscheeten-corporal-list-row__name">
							<?php if ($nameLinks) : ?>
								<a class="schiebenscheeten-link-strong" href="<?php echo RouteService::participantEdit((int) $item->id); ?>">
									<?php echo htmlspecialchars($item->lastname . ', ' . $item->firstname, ENT_QUOTES, 'UTF-8'); ?>
								</a>
							<?php else : ?>
								<strong><?php echo htmlspecialchars($item->lastname . ', ' . $item->firstname, ENT_QUOTES, 'UTF-8'); ?></strong>
							<?php endif; ?>
							<?php echo $item->is_deceased ? '<span class="schiebenscheeten-mode-badge">Archiv</span>' : ''; ?>
						</div>
						<div class="schiebenscheeten-corporal-list-row__rott"><?php echo htmlspecialchars((string) $item->current_rott_title, ENT_QUOTES, 'UTF-8'); ?></div>
						<div class="schiebenscheeten-corporal-list-row__march">
							<?php if ($historyYears > 0 || $anniversarySourceYear > 0) : ?>
								<strong>seit <?php echo $anniversarySourceYear > 0 ? $anniversarySourceYear : '-'; ?></strong>
								<span title="<?php echo htmlspecialchars((string) ($item->marched_years ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
									letzter <?php echo (int) $item->last_marched_year > 0 ? (int) $item->last_marched_year : '-'; ?> · <?php echo $historyYears; ?> Ausmärsche
								</span>
							<?php else : ?>
								<strong>-</strong>
								<span>keine Historie</span>
							<?php endif; ?>
							<?php if ($currentAnniversary) : ?><span class="schiebenscheeten-pill is-warning"><?php echo $currentAnniversary; ?> Jahre <?php echo $targetYear; ?></span><?php endif; ?>
						</div>
						<div class="schiebenscheeten-corporal-list-row__honors">
							<?php if ($recordedHonorYears || trim((string) $item->honors) !== '') : ?>
								<div class="schiebenscheeten-anniversary-tags">
									<?php foreach ($recordedHonorYears as $label) : ?><em><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></em><?php endforeach; ?>
									<?php if (trim((string) $item->honors) !== '') : ?><em><?php echo htmlspecialchars((string) $item->honors, ENT_QUOTES, 'UTF-8'); ?></em><?php endif; ?>
								</div>
							<?php else : ?>
								<span class="schiebenscheeten-muted">Keine Ehrungsjahre</span>
							<?php endif; ?>
						</div>
						<div class="schiebenscheeten-corporal-list-row__actions">
							<a class="btn btn-secondary" href="<?php echo RouteService::participantEdit((int) $item->id); ?>"><span class="fa fa-id-card-o" aria-hidden="true"></span> Personalakte</a>
						</div>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>

</section>
