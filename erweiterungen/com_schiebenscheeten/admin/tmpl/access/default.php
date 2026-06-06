<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$data = $this->data;
$roleLabels = [
	'registrar' => 'Einschreiber',
	'registrar_admin' => 'Einschreiber-Admin',
	'korporal' => 'Korporal',
	'officer_rott' => 'Offizier dieses Rotts',
	'webmaster' => 'Rott-Webmaster (Frontend)',
];
?>
<div class="row">
	<div class="col-xl-4 col-lg-6">
		<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=access.saveRottUser'); ?>" method="post" class="schiebenscheeten-card">
			<h2>Rott-Benutzer</h2>
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_USER'); ?></label>
			<select class="form-select" name="user_id" required>
				<option value="">-</option>
				<?php foreach ($data['users'] as $user) : ?>
					<option value="<?php echo (int) $user->id; ?>"><?php echo htmlspecialchars($user->name . ' (' . $user->username . ')', ENT_QUOTES, 'UTF-8'); ?></option>
				<?php endforeach; ?>
			</select>
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_ROTT'); ?></label>
			<select class="form-select" name="rott_id" required>
				<?php foreach ($data['rotts'] as $rott) : ?>
					<option value="<?php echo (int) $rott->id; ?>"><?php echo htmlspecialchars($rott->title, ENT_QUOTES, 'UTF-8'); ?></option>
				<?php endforeach; ?>
			</select>
			<label>Rolle</label>
			<select class="form-select" name="role_code">
				<option value="registrar">Einschreiber</option>
				<option value="registrar_admin">Einschreiber-Admin</option>
				<option value="korporal">Korporal</option>
				<option value="officer_rott">Offizier dieses Rotts</option>
				<option value="webmaster">Rott-Webmaster (Frontend)</option>
			</select>
			<div class="schiebenscheeten-switches">
				<label><input type="checkbox" name="can_register" value="1" checked> Einschreiben erlaubt</label>
				<label><input type="checkbox" name="can_view_rott" value="1" checked> Rottansicht</label>
				<label><input type="checkbox" name="can_view_money" value="1" checked> Beträge sehen (nicht für Offiziere)</label>
				<label>Einschreiber-Admin darf alle Drucklisten aller Rotts drucken</label>
				<label>Korporal darf Jubiläen/Ehrungen ändern</label>
				<label><input type="checkbox" name="published" value="1" checked> Aktiv</label>
			</div>
			<button class="btn btn-primary" type="submit"><span class="fa fa-save" aria-hidden="true"></span> Speichern</button>
			<?php echo HTMLHelper::_('form.token'); ?>
		</form>

		<table class="table table-striped mt-3">
			<thead><tr><th>Benutzer</th><th>Rott</th><th>Rolle</th><th>Geld</th><th>Jubiläen</th><th>Aktiv</th><th></th></tr></thead>
			<tbody>
				<?php foreach ($data['rott_users'] as $item) : ?>
					<tr>
						<td><?php echo htmlspecialchars($item->name . ' (' . $item->username . ')', ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($item->rott_title, ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars((string) ($roleLabels[$item->role_code] ?? $item->role_code), ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo $item->can_view_money ? 'ja' : 'nein'; ?></td>
						<td><?php echo $item->can_edit_honors ? 'ändern' : 'nur lesen'; ?></td>
						<td><?php echo $item->published ? 'ja' : 'nein'; ?></td>
						<td>
							<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=access.deleteRottUser'); ?>" method="post" onsubmit="return confirm('Diese Schiebenscheeten-Zuordnung wirklich löschen? Der Joomla-Benutzer bleibt erhalten.');">
								<input type="hidden" name="user_id" value="<?php echo (int) $item->user_id; ?>">
								<button class="btn btn-sm btn-danger" type="submit"><span class="fa fa-trash" aria-hidden="true"></span> Löschen</button>
								<?php echo HTMLHelper::_('form.token'); ?>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<div class="col-xl-4 col-lg-6">
		<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=access.saveOfficerUser'); ?>" method="post" class="schiebenscheeten-card">
			<h2>Offiziere Gesamt</h2>
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_USER'); ?></label>
			<select class="form-select" name="user_id" required>
				<option value="">-</option>
				<?php foreach ($data['users'] as $user) : ?>
					<option value="<?php echo (int) $user->id; ?>"><?php echo htmlspecialchars($user->name . ' (' . $user->username . ')', ENT_QUOTES, 'UTF-8'); ?></option>
				<?php endforeach; ?>
			</select>
			<div class="schiebenscheeten-switches">
				<label><input type="checkbox" name="can_view_all" value="1" checked> Alle Rotts sehen</label>
				<label>Beträge bleiben für Offiziere ausgeblendet</label>
				<label><input type="checkbox" name="published" value="1" checked> Aktiv</label>
			</div>
			<button class="btn btn-primary" type="submit"><span class="fa fa-save" aria-hidden="true"></span> Speichern</button>
			<?php echo HTMLHelper::_('form.token'); ?>
		</form>

		<table class="table table-striped mt-3">
			<thead><tr><th>Benutzer</th><th>Alle</th><th>Geld</th><th>Aktiv</th><th></th></tr></thead>
			<tbody>
				<?php foreach ($data['officer_users'] as $item) : ?>
					<tr>
						<td><?php echo htmlspecialchars($item->name . ' (' . $item->username . ')', ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo $item->can_view_all ? 'ja' : 'nein'; ?></td>
						<td><?php echo $item->can_view_money ? 'ja' : 'nein'; ?></td>
						<td><?php echo $item->published ? 'ja' : 'nein'; ?></td>
						<td>
							<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=access.deleteOfficerUser'); ?>" method="post" onsubmit="return confirm('Diese Schiebenscheeten-Zuordnung wirklich löschen? Der Joomla-Benutzer bleibt erhalten.');">
								<input type="hidden" name="user_id" value="<?php echo (int) $item->user_id; ?>">
								<button class="btn btn-sm btn-danger" type="submit"><span class="fa fa-trash" aria-hidden="true"></span> Löschen</button>
								<?php echo HTMLHelper::_('form.token'); ?>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<div class="col-xl-4 col-lg-6">
		<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=access.saveShootingUser'); ?>" method="post" class="schiebenscheeten-card">
			<h2><?php echo Text::_('COM_SCHIEBENSCHEETEN_ACCESS_SHOOTING_USERS'); ?></h2>
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_USER'); ?></label>
			<select class="form-select" name="user_id" required>
				<option value="">-</option>
				<?php foreach ($data['users'] as $user) : ?>
					<option value="<?php echo (int) $user->id; ?>"><?php echo htmlspecialchars($user->name . ' (' . $user->username . ')', ENT_QUOTES, 'UTF-8'); ?></option>
				<?php endforeach; ?>
			</select>
			<label><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_COMPETITION'); ?></label>
			<select class="form-select" name="competition_code">
				<option value="">Alle Wettbewerbe</option>
				<?php foreach ($data['competitions'] as $competition) : ?>
					<option value="<?php echo htmlspecialchars($competition->code, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($competition->title, ENT_QUOTES, 'UTF-8'); ?></option>
				<?php endforeach; ?>
			</select>
			<div class="schiebenscheeten-switches">
				<label><input type="checkbox" name="can_capture_shots" value="1" checked> Ergebnisse erfassen</label>
				<label><input type="checkbox" name="can_publish_live" value="1"> Live freigeben</label>
				<label><input type="checkbox" name="published" value="1" checked> Aktiv</label>
			</div>
			<button class="btn btn-primary" type="submit"><span class="fa fa-save" aria-hidden="true"></span> Speichern</button>
			<?php echo HTMLHelper::_('form.token'); ?>
		</form>

		<table class="table table-striped mt-3">
			<thead><tr><th>Benutzer</th><th>Wettbewerb</th><th>Live</th><th>Aktiv</th><th></th></tr></thead>
			<tbody>
				<?php foreach ($data['shooting_users'] as $item) : ?>
					<tr>
						<td><?php echo htmlspecialchars($item->name . ' (' . $item->username . ')', ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars((string) ($item->competition_title ?: 'Alle'), ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo $item->can_publish_live ? 'ja' : 'nein'; ?></td>
						<td><?php echo $item->published ? 'ja' : 'nein'; ?></td>
						<td>
							<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=access.deleteShootingUser'); ?>" method="post" onsubmit="return confirm('Diese Schiebenscheeten-Zuordnung wirklich löschen? Der Joomla-Benutzer bleibt erhalten.');">
								<input type="hidden" name="user_id" value="<?php echo (int) $item->user_id; ?>">
								<button class="btn btn-sm btn-danger" type="submit"><span class="fa fa-trash" aria-hidden="true"></span> Löschen</button>
								<?php echo HTMLHelper::_('form.token'); ?>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
