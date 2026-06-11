<?php





defined('_JEXEC') or die;





use Joomla\CMS\HTML\HTMLHelper;


use Joomla\CMS\Uri\Uri;


use Joomla\CMS\Router\Route;





$data = $this->data;


$event = $data['event'];


$participants = $data['participants'];


$officers = $data['officers'];


$corporals = $data['corporals'];


$allEvents = $data['allEvents'] ?? [];


$returnUrl = base64_encode(Uri::getInstance()->toString());


$app = \Joomla\CMS\Factory::getApplication();


$filterYear = $app->getUserStateFromRequest('com_schiebenscheeten.officerboard.event_year', 'filter_event_year', 0, 'int');





$ranks = [


	'Oberst' => 'Oberst',


	'Oberstleutnant' => 'Oberstleutnant',


	'Major' => 'Major',


	'Adjutant' => 'Adjutant',


	'Hauptmann' => 'Hauptmann',


	'Oberleutnant' => 'Oberleutnant',


	'Leutnant' => 'Leutnant',


];





?>


<section class="schiebenscheeten-app schiebenscheeten-registration">


	<header class="schiebenscheeten-registration-hero">


		<div>


			<p class="schiebenscheeten-registration-hero__eyebrow">Verwaltung</p>


			<h1>Offizierskorps & Gremien</h1>


			<p>Fest-Jahr <?php echo (int) $event->event_year; ?></p>


		</div>


		<div class="schiebenscheeten-hero-stats schiebenscheeten-hero-stats--compact">


			<div class="schiebenscheeten-hero-total">


				<span>Offiziere</span>


				<strong><?php echo count($officers); ?> / 16</strong>


			</div>


		</div>


	</header>


	


	<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=officerboard', false); ?>" method="post" id="filter-form" style="margin-bottom: 20px; background: white; padding: 15px; border-radius: 8px; border: 1px solid #e0e0e0; display: flex; align-items: center; gap: 15px;">


		<label for="filter_event_year" style="margin: 0; font-weight: bold;">Arbeits-Festjahr ändern:</label>


		<select name="filter_event_year" id="filter_event_year" class="form-control" style="width: 200px;" onchange="document.getElementById('filter-form').submit();">


			<?php $selectedYear = $filterYear > 0 ? $filterYear : (int) $event->event_year; ?>


			<?php foreach ($allEvents as $e) : ?>


				<option value="<?php echo (int) $e->event_year; ?>" <?php echo $selectedYear === (int)$e->event_year ? 'selected' : ''; ?>>


					<?php echo (int) $e->event_year; ?>


				</option>


			<?php endforeach; ?>


		</select>


		<span class="schiebenscheeten-muted" style="font-size: 0.9em;">Wechsle das Jahr, um die Historie für Archivzwecke einzusehen oder zu bearbeiten, ohne das Live-System zu stören.</span>


	</form>





	<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=officerboard.saveBoard', false); ?>" method="post">


		<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">





		<div class="schiebenscheeten-person-editor-layout">


			<div class="schiebenscheeten-person-editor-main" style="flex: 2;">


				


				<section class="schiebenscheeten-registration-table-panel">


					<div class="schiebenscheeten-panel-head">


						<h2>Sonderrollen an der Spitze</h2>


						<span>Fest-Jahr <?php echo (int) $event->event_year; ?></span>


					</div>


					<div class="schiebenscheeten-form-section">


						<div class="schiebenscheeten-required-grid">


							<label>Fähnrich


								<select name="ensign_participant_id">


									<option value="">- Keiner -</option>


									<?php foreach ($officers as $p) : ?>


										<option value="<?php echo (int) $p->id; ?>" <?php echo (int) $event->ensign_participant_id === (int) $p->id ? 'selected' : ''; ?>>


											<?php echo htmlspecialchars($p->lastname . ', ' . $p->firstname . ' (' . $p->rott_title . ')', ENT_QUOTES, 'UTF-8'); ?>


										</option>


									<?php endforeach; ?>


								</select>


							</label>
							<div style="margin-top: 5px;">
								<?php
								$ensign_portrait_url = '';
								foreach ($participants as $p) {
									if ($p->id == $event->ensign_participant_id) {
										$ensign_portrait_url = $p->portrait_url;
										break;
									}
								}
								$form = new \Joomla\CMS\Form\Form('mediaform_ensign');
								$form->load('<form><field name="ensign_portrait_url" type="media" directory="schiebenscheeten/portraits" /></form>');
								echo $form->getInput('ensign_portrait_url', null, $ensign_portrait_url);
								?>
							</div>


							<label>Tambourmajor


								<select name="tambour_participant_id">


									<option value="">- Keiner -</option>


									<?php foreach ($participants as $p) : ?>


										<option value="<?php echo (int) $p->id; ?>" <?php echo (int) $event->tambour_participant_id === (int) $p->id ? 'selected' : ''; ?>>


											<?php echo htmlspecialchars($p->lastname . ', ' . $p->firstname . ' (' . $p->rott_title . ')', ENT_QUOTES, 'UTF-8'); ?>


										</option>


									<?php endforeach; ?>


								</select>


							</label>
							<div style="margin-top: 5px;">
								<?php
								$tambour_portrait_url = '';
								foreach ($participants as $p) {
									if ($p->id == $event->tambour_participant_id) {
										$tambour_portrait_url = $p->portrait_url;
										break;
									}
								}
								$form = new \Joomla\CMS\Form\Form('mediaform_tambour');
								$form->load('<form><field name="tambour_portrait_url" type="media" directory="schiebenscheeten/portraits" /></form>');
								echo $form->getInput('tambour_portrait_url', null, $tambour_portrait_url);
								?>
							</div>


						</div>


					</div>


				</section>





				<section class="schiebenscheeten-registration-table-panel">


					<div class="schiebenscheeten-panel-head">


						<h2>Magistrat</h2>


						<span>Fest-Jahr <?php echo (int) $event->event_year; ?></span>


					</div>


					<div class="schiebenscheeten-form-section">


						<div class="schiebenscheeten-required-grid">


							<label>Gemeindedirektor


								<select name="magistrat_direktor_id">


									<option value="">- Keiner -</option>


									<?php foreach ($participants as $p) : ?>


										<option value="<?php echo (int) $p->id; ?>" <?php echo (int) $event->magistrat_direktor_id === (int) $p->id ? 'selected' : ''; ?>><?php echo htmlspecialchars($p->lastname . ', ' . $p->firstname . ' (' . $p->rott_title . ')', ENT_QUOTES, 'UTF-8'); ?></option>


									<?php endforeach; ?>


								</select>


							</label>
							<div style="margin-top: 5px;">
								<?php
								$magistrat_direktor_portrait_url = '';
								foreach ($participants as $p) {
									if ($p->id == $event->magistrat_direktor_id) {
										$magistrat_direktor_portrait_url = $p->portrait_url;
										break;
									}
								}
								$form = new \Joomla\CMS\Form\Form('mediaform_magistrat_direktor');
								$form->load('<form><field name="magistrat_direktor_portrait_url" type="media" directory="schiebenscheeten/portraits" /></form>');
								echo $form->getInput('magistrat_direktor_portrait_url', null, $magistrat_direktor_portrait_url);
								?>
							</div>


							<label>Bürgermeister


								<select name="magistrat_buergermeister_id">


									<option value="">- Keiner -</option>


									<?php foreach ($participants as $p) : ?>


										<option value="<?php echo (int) $p->id; ?>" <?php echo (int) $event->magistrat_buergermeister_id === (int) $p->id ? 'selected' : ''; ?>><?php echo htmlspecialchars($p->lastname . ', ' . $p->firstname . ' (' . $p->rott_title . ')', ENT_QUOTES, 'UTF-8'); ?></option>


									<?php endforeach; ?>


								</select>


							</label>
							<div style="margin-top: 5px;">
								<?php
								$magistrat_buergermeister_portrait_url = '';
								foreach ($participants as $p) {
									if ($p->id == $event->magistrat_buergermeister_id) {
										$magistrat_buergermeister_portrait_url = $p->portrait_url;
										break;
									}
								}
								$form = new \Joomla\CMS\Form\Form('mediaform_magistrat_buergermeister');
								$form->load('<form><field name="magistrat_buergermeister_portrait_url" type="media" directory="schiebenscheeten/portraits" /></form>');
								echo $form->getInput('magistrat_buergermeister_portrait_url', null, $magistrat_buergermeister_portrait_url);
								?>
							</div>


							<label>Stelv. Bürgermeister


								<select name="magistrat_stelv_buergermeister_id">


									<option value="">- Keiner -</option>


									<?php foreach ($participants as $p) : ?>


										<option value="<?php echo (int) $p->id; ?>" <?php echo (int) $event->magistrat_stelv_buergermeister_id === (int) $p->id ? 'selected' : ''; ?>><?php echo htmlspecialchars($p->lastname . ', ' . $p->firstname . ' (' . $p->rott_title . ')', ENT_QUOTES, 'UTF-8'); ?></option>


									<?php endforeach; ?>


								</select>


							</label>
							<div style="margin-top: 5px;">
								<?php
								$magistrat_stelv_buergermeister_portrait_url = '';
								foreach ($participants as $p) {
									if ($p->id == $event->magistrat_stelv_buergermeister_id) {
										$magistrat_stelv_buergermeister_portrait_url = $p->portrait_url;
										break;
									}
								}
								$form = new \Joomla\CMS\Form\Form('mediaform_magistrat_stelv_buergermeister');
								$form->load('<form><field name="magistrat_stelv_buergermeister_portrait_url" type="media" directory="schiebenscheeten/portraits" /></form>');
								echo $form->getInput('magistrat_stelv_buergermeister_portrait_url', null, $magistrat_stelv_buergermeister_portrait_url);
								?>
							</div>


							<label>Magistrat


								<select name="magistrat_magistrat_id">


									<option value="">- Keiner -</option>


									<?php foreach ($participants as $p) : ?>


										<option value="<?php echo (int) $p->id; ?>" <?php echo (int) $event->magistrat_magistrat_id === (int) $p->id ? 'selected' : ''; ?>><?php echo htmlspecialchars($p->lastname . ', ' . $p->firstname . ' (' . $p->rott_title . ')', ENT_QUOTES, 'UTF-8'); ?></option>


									<?php endforeach; ?>


								</select>


							</label>
							<div style="margin-top: 5px;">
								<?php
								$magistrat_magistrat_portrait_url = '';
								foreach ($participants as $p) {
									if ($p->id == $event->magistrat_magistrat_id) {
										$magistrat_magistrat_portrait_url = $p->portrait_url;
										break;
									}
								}
								$form = new \Joomla\CMS\Form\Form('mediaform_magistrat_magistrat');
								$form->load('<form><field name="magistrat_magistrat_portrait_url" type="media" directory="schiebenscheeten/portraits" /></form>');
								echo $form->getInput('magistrat_magistrat_portrait_url', null, $magistrat_magistrat_portrait_url);
								?>
							</div>


						</div>


					</div>


				</section>





				<section class="schiebenscheeten-registration-table-panel">


					<div class="schiebenscheeten-panel-head">


						<h2>Offizierskorps</h2>


						<span>Die 16 aktiven Offiziere</span>


					</div>


					<table class="table table-striped">


						<thead>


							<tr>


								<th style="width: 80px; cursor: pointer; user-select: none;" class="sortable-col" data-col="order">Rangfolge <span class="fa fa-sort"></span></th>


								<th style="cursor: pointer; user-select: none;" class="sortable-col" data-col="name">Name <span class="fa fa-sort"></span></th>


								<th style="cursor: pointer; user-select: none;" class="sortable-col" data-col="rott">Rott <span class="fa fa-sort"></span></th>


								<th style="cursor: pointer; user-select: none;" class="sortable-col" data-col="rank">Rang <span class="fa fa-sort"></span></th>


								<th>Portrait</th>


								<th>Aktion</th>


							</tr>


						</thead>


						<tbody>


							<?php foreach ($officers as $officer) : ?>


								<tr>


									<td>


										<input type="hidden" name="officer_id[]" value="<?php echo (int) $officer->id; ?>">


										<input type="number" name="officer_order[]" class="form-control" value="<?php echo (int) $officer->officer_order ?: ''; ?>" min="1" max="99" style="width: 70px;">


									</td>


									<td style="vertical-align: middle;">


										<strong><?php echo htmlspecialchars($officer->lastname . ', ' . $officer->firstname, ENT_QUOTES, 'UTF-8'); ?></strong>


									</td>


									<td style="vertical-align: middle;">


										<span class="schiebenscheeten-muted"><?php echo htmlspecialchars((string) $officer->rott_title, ENT_QUOTES, 'UTF-8'); ?></span>


									</td>


									<td>


										<select name="officer_rank_title[]" class="form-control" style="width: 100%;">


											<option value="">- Wählen -</option>


											<?php foreach ($ranks as $val => $label) : ?>


												<option value="<?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $officer->officer_rank_title === $val ? 'selected' : ''; ?>><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></option>


											<?php endforeach; ?>


										</select>


									</td>


									<td>


										<?php 


										$form = new \Joomla\CMS\Form\Form('mediaform_'.$officer->id);


										$form->load('<form><field name="officer_portrait_url['.$officer->id.']" type="media" directory="schiebenscheeten/portraits" /></form>');


										echo $form->getInput('officer_portrait_url['.$officer->id.']', null, $officer->portrait_url);


										?>


									</td>


									<td style="vertical-align: middle; white-space: nowrap;">


										<button type="button" class="btn btn-sm btn-danger retire-btn" data-id="<?php echo (int) $officer->id; ?>" data-name="<?php echo htmlspecialchars($officer->firstname . ' ' . $officer->lastname, ENT_QUOTES, 'UTF-8'); ?>">


											Verabschieden


										</button>


									</td>


								</tr>


							<?php endforeach; ?>


							<?php if (!$officers) : ?>


								<tr>


									<td colspan="5" class="text-center schiebenscheeten-muted">Noch keine Offiziere vorhanden.</td>


								</tr>


							<?php endif; ?>


						</tbody>


					</table>


					


					<div class="schiebenscheeten-form-actions" style="margin: 20px; text-align: right;">


						<button type="submit" class="btn btn-success"><span class="fa fa-save" aria-hidden="true"></span> Änderungen speichern</button>


					</div>


				</section>


				


				<section class="schiebenscheeten-registration-table-panel">


					<div class="schiebenscheeten-panel-head">


						<h2>Korporalschaft</h2>


						<span>Die aktiven Korporäle</span>


					</div>


					<table class="table table-striped">


						<thead>


							<tr>


								<th style="width: 150px; cursor: pointer; user-select: none;" class="sortable-col" data-col="rott">Rott <span class="fa fa-sort"></span></th>


								<th style="cursor: pointer; user-select: none;" class="sortable-col" data-col="name">Name <span class="fa fa-sort"></span></th>


								<th>Portrait</th>


								<th>Aktion</th>


							</tr>


						</thead>


						<tbody>


							<?php foreach ($corporals as $corporal) : ?>


								<tr>


									<td style="vertical-align: middle;">


										<input type="hidden" name="corporal_id[]" value="<?php echo (int) $corporal->id; ?>">


										<span class="schiebenscheeten-muted"><?php echo htmlspecialchars((string) $corporal->rott_title, ENT_QUOTES, 'UTF-8'); ?></span>


									</td>


									<td style="vertical-align: middle;">


										<strong><?php echo htmlspecialchars($corporal->lastname . ', ' . $corporal->firstname, ENT_QUOTES, 'UTF-8'); ?></strong>


									</td>


									<td>


										<?php 


										$form = new \Joomla\CMS\Form\Form('mediaform_corp_'.$corporal->id);


										$form->load('<form><field name="corporal_portrait_url['.$corporal->id.']" type="media" directory="schiebenscheeten/portraits" /></form>');


										echo $form->getInput('corporal_portrait_url['.$corporal->id.']', null, $corporal->portrait_url);


										?>


									</td>


									<td style="vertical-align: middle;">


										<button type="button" class="btn btn-sm btn-danger retire-corporal-btn" data-id="<?php echo (int) $corporal->id; ?>" data-name="<?php echo htmlspecialchars($corporal->firstname . ' ' . $corporal->lastname, ENT_QUOTES, 'UTF-8'); ?>">


											Verabschieden


										</button>


									</td>


								</tr>


							<?php endforeach; ?>


							<?php if (!$corporals) : ?>


								<tr>


									<td colspan="3" class="text-center schiebenscheeten-muted">Noch keine Korporäle vorhanden.</td>


								</tr>


							<?php endif; ?>


						</tbody>


					</table>


					


					<div class="schiebenscheeten-form-actions" style="margin: 20px; text-align: right;">


						<button type="submit" class="btn btn-success"><span class="fa fa-save" aria-hidden="true"></span> Änderungen speichern</button>


					</div>


				</section>


				<?php echo HTMLHelper::_('form.token'); ?>


			</div>


			


			<aside class="schiebenscheeten-person-editor-side" style="flex: 1;">


				<section class="schiebenscheeten-registration-table-panel">


					<div class="schiebenscheeten-panel-head">


						<h2>Neuen Offizier ernennen</h2>


						<span>Bürgerschützen befördern</span>


					</div>


					<div class="schiebenscheeten-form-section" style="padding: 15px;">


						<p class="schiebenscheeten-muted">Wähle einen Bürgerschützen aus, um ihn in den aktiven Offiziers-Stand (O) zu erheben.</p>


						<div style="display: flex; flex-direction: column; gap: 15px; margin-top: 15px;">


							<label style="display: block;">


								<strong style="display: block; margin-bottom: 5px;">Bürgerschütze</strong>


								<select id="new_officer_id" class="form-control" style="width: 100%;">


									<option value="">- Person auswählen -</option>


									<?php foreach ($participants as $p) : ?>


										<?php if ($p->status_code !== 'O') : ?>


											<option value="<?php echo (int) $p->id; ?>"><?php echo htmlspecialchars($p->lastname . ', ' . $p->firstname . ' (' . $p->rott_title . ')', ENT_QUOTES, 'UTF-8'); ?></option>


										<?php endif; ?>


									<?php endforeach; ?>


								</select>


							</label>


							<button type="button" class="btn btn-primary promote-btn" style="width: 100%; margin-top: 10px;">


								<span class="fa fa-arrow-up" aria-hidden="true"></span> Offizier ernennen


							</button>


						</div>


					</div>


				</section>





				<section class="schiebenscheeten-registration-table-panel" style="margin-top: 20px;">


					<div class="schiebenscheeten-panel-head">


						<h2>Neuen Korporal ernennen</h2>


						<span>Bürgerschützen befördern</span>


					</div>


					<div class="schiebenscheeten-form-section" style="padding: 15px;">


						<p class="schiebenscheeten-muted">Wähle einen Bürgerschützen aus, um ihn zum Korporal (K) zu erheben.</p>


						<div style="display: flex; flex-direction: column; gap: 15px; margin-top: 15px;">


							<label style="display: block;">


								<strong style="display: block; margin-bottom: 5px;">Bürgerschütze</strong>


								<select id="new_corporal_id" class="form-control" style="width: 100%;">


									<option value="">- Person auswählen -</option>


									<?php foreach ($participants as $p) : ?>


										<?php if ($p->status_code !== 'K' && $p->status_code !== 'O') : ?>


											<option value="<?php echo (int) $p->id; ?>"><?php echo htmlspecialchars($p->lastname . ', ' . $p->firstname . ' (' . $p->rott_title . ')', ENT_QUOTES, 'UTF-8'); ?></option>


										<?php endif; ?>


									<?php endforeach; ?>


								</select>


							</label>


							<button type="button" class="btn btn-primary promote-corporal-btn" style="width: 100%; margin-top: 10px;">


								<span class="fa fa-arrow-up" aria-hidden="true"></span> Korporal ernennen


							</button>


						</div>


					</div>


				</section>


			</aside>


		</div>


	</form>





	<form id="promote-form" action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=officerboard.promote', false); ?>" method="post" style="display: none;">


		<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">


		<input type="hidden" name="new_officer_id" id="promote_input" value="">


		<?php echo HTMLHelper::_('form.token'); ?>


	</form>





	<form id="retire-form" action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=officerboard.retire', false); ?>" method="post" style="display: none;">


		<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">


		<input type="hidden" name="retire_officer_id" id="retire_input" value="">


		<?php echo HTMLHelper::_('form.token'); ?>


	</form>





	<form id="promote-corporal-form" action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=officerboard.promoteKorporal', false); ?>" method="post" style="display: none;">


		<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">


		<input type="hidden" name="new_corporal_id" id="promote_corporal_input" value="">


		<?php echo HTMLHelper::_('form.token'); ?>


	</form>





	<form id="retire-corporal-form" action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=officerboard.retireKorporal', false); ?>" method="post" style="display: none;">


		<input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8'); ?>">


		<input type="hidden" name="retire_corporal_id" id="retire_corporal_input" value="">


		<?php echo HTMLHelper::_('form.token'); ?>


	</form>





</section>





<script>


document.addEventListener('DOMContentLoaded', () => {


	const promoteBtn = document.querySelector('.promote-btn');


	const promoteSelect = document.getElementById('new_officer_id');


	const promoteForm = document.getElementById('promote-form');


	const promoteInput = document.getElementById('promote_input');





	if (promoteBtn && promoteSelect) {


		promoteBtn.addEventListener('click', () => {


			if (!promoteSelect.value) {


				alert('Bitte zuerst eine Person auswählen.');


				return;


			}


			if (confirm('Soll diese Person wirklich zum Offizier befördert werden?')) {


				promoteInput.value = promoteSelect.value;


				promoteForm.submit();


			}


		});


	}





	const retireBtns = document.querySelectorAll('.retire-btn');


	const retireForm = document.getElementById('retire-form');


	const retireInput = document.getElementById('retire_input');





	retireBtns.forEach(btn => {


		btn.addEventListener('click', () => {


			const name = btn.getAttribute('data-name');


			if (confirm(name + ' wirklich als Offizier verabschieden? Er wird damit wieder zum Bürgerschützen und bekommt den "Ehemaligen"-Eintrag für die Chronik.')) {


				retireInput.value = btn.getAttribute('data-id');


				retireForm.submit();


			}


		});


	});





	const promoteCorpBtn = document.querySelector('.promote-corporal-btn');


	const promoteCorpSelect = document.getElementById('new_corporal_id');


	const promoteCorpForm = document.getElementById('promote-corporal-form');


	const promoteCorpInput = document.getElementById('promote_corporal_input');





	if (promoteCorpBtn && promoteCorpSelect) {


		promoteCorpBtn.addEventListener('click', () => {


			if (!promoteCorpSelect.value) {


				alert('Bitte zuerst eine Person auswählen.');


				return;


			}


			if (confirm('Soll diese Person wirklich zum Korporal befördert werden?')) {


				promoteCorpInput.value = promoteCorpSelect.value;


				promoteCorpForm.submit();


			}


		});


	}





	const retireCorpBtns = document.querySelectorAll('.retire-corporal-btn');


	const retireCorpForm = document.getElementById('retire-corporal-form');


	const retireCorpInput = document.getElementById('retire_corporal_input');





	retireCorpBtns.forEach(btn => {


		btn.addEventListener('click', () => {


			const name = btn.getAttribute('data-name');


			if (confirm(name + ' wirklich als Korporal verabschieden? Er wird damit wieder zum normalen Bürgerschützen.')) {


				retireCorpInput.value = btn.getAttribute('data-id');


				retireCorpForm.submit();


			}


		});


	});





	// Table Sorting Logic


	const getCellValue = (tr, colType) => {


		if (colType === 'order') {


			const input = tr.querySelector('input[name="officer_order[]"]');


			return input && input.value ? parseInt(input.value, 10) : 9999;


		}


		if (colType === 'name') {


			const el = tr.querySelector('strong');


			return el ? el.textContent.trim().toLowerCase() : '';


		}


		if (colType === 'rott') {


			const el = tr.querySelector('.schiebenscheeten-muted');


			return el ? el.textContent.trim().toLowerCase() : '';


		}


		if (colType === 'rank') {


			const el = tr.querySelector('span');


			return el ? el.textContent.trim().toLowerCase() : '';


		}


		return '';


	};





	const comparer = (colType, asc) => (a, b) => {


		const v1 = getCellValue(asc ? a : b, colType);


		const v2 = getCellValue(asc ? b : a, colType);


		if (v1 === '' || v2 === '' || isNaN(v1) || isNaN(v2)) {


			return v1.toString().localeCompare(v2.toString());


		}


		return v1 - v2;


	};





	document.querySelectorAll('th.sortable-col').forEach(th => th.addEventListener('click', (() => {


		const tbody = th.closest('table').querySelector('tbody');


		Array.from(tbody.querySelectorAll('tr'))


			.sort(comparer(th.getAttribute('data-col'), this.asc = !this.asc))


			.forEach(tr => tbody.appendChild(tr));


	})));


});


</script>


