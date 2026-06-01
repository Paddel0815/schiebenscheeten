<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class AccessModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		return [
			'users' => $this->getUsers(),
			'rotts' => $this->getRottOptions(),
			'competitions' => $this->getCompetitions(),
			'rott_users' => $this->getRottUsers(),
			'officer_users' => $this->getOfficerUsers(),
			'shooting_users' => $this->getShootingUsers(),
		];
	}

	public function saveRottUser(array $data): void
	{
		$userId = (int) ($data['user_id'] ?? 0);
		$rottId = (int) ($data['rott_id'] ?? 0);

		if ($userId <= 0 || $rottId <= 0) {
			throw new \RuntimeException('Benutzer und Rott sind Pflicht.');
		}

		$db = $this->getDatabase();
		$roleCode = $this->normaliseRottRole((string) ($data['role_code'] ?? 'registrar'));
		$item = (object) [
			'user_id' => $userId,
			'rott_id' => $rottId,
			'role_code' => $roleCode,
			'can_register' => $roleCode === 'officer_rott' ? 0 : (!empty($data['can_register']) ? 1 : 0),
			'can_view_rott' => !empty($data['can_view_rott']) ? 1 : 0,
			'can_view_money' => $roleCode === 'officer_rott' ? 0 : (!empty($data['can_view_money']) || $roleCode === 'registrar_admin' ? 1 : 0),
			'can_edit_honors' => $roleCode === 'korporal' ? 1 : 0,
			'published' => !empty($data['published']) ? 1 : 0,
		];

		if ($this->rottUserExists($userId)) {
			$before = $this->loadRottUser($userId);
			$db->updateObject('#__schiebenscheeten_user_rotts', $item, 'user_id');
		} else {
			$before = null;
			$db->insertObject('#__schiebenscheeten_user_rotts', $item);
		}
		$this->audit('access_rott_user', $userId, $before ? 'update' : 'create', $before, $this->loadRottUser($userId));
	}

	public function saveOfficerUser(array $data): void
	{
		$userId = (int) ($data['user_id'] ?? 0);

		if ($userId <= 0) {
			throw new \RuntimeException('Benutzer ist Pflicht.');
		}

		$db = $this->getDatabase();
		$item = (object) [
			'user_id' => $userId,
			'can_view_all' => !empty($data['can_view_all']) ? 1 : 0,
			'can_view_money' => 0,
			'published' => !empty($data['published']) ? 1 : 0,
		];

		if ($this->officerUserExists($userId)) {
			$before = $this->loadOfficerUser($userId);
			$db->updateObject('#__schiebenscheeten_officer_users', $item, 'user_id');
		} else {
			$before = null;
			$db->insertObject('#__schiebenscheeten_officer_users', $item);
		}
		$this->audit('access_officer_user', $userId, $before ? 'update' : 'create', $before, $this->loadOfficerUser($userId));
	}

	public function saveShootingUser(array $data): void
	{
		$userId = (int) ($data['user_id'] ?? 0);

		if ($userId <= 0) {
			throw new \RuntimeException('Benutzer ist Pflicht.');
		}

		$db = $this->getDatabase();
		$competitionCode = trim((string) ($data['competition_code'] ?? ''));
		$item = (object) [
			'user_id' => $userId,
			'competition_code' => $competitionCode !== '' ? $competitionCode : null,
			'can_capture_shots' => !empty($data['can_capture_shots']) ? 1 : 0,
			'can_publish_live' => !empty($data['can_publish_live']) ? 1 : 0,
			'published' => !empty($data['published']) ? 1 : 0,
		];

		if ($this->shootingUserExists($userId)) {
			$before = $this->loadShootingUser($userId);
			$db->updateObject('#__schiebenscheeten_shooting_users', $item, 'user_id');
		} else {
			$before = null;
			$db->insertObject('#__schiebenscheeten_shooting_users', $item);
		}
		$this->audit('access_shooting_user', $userId, $before ? 'update' : 'create', $before, $this->loadShootingUser($userId));
	}

	public function deleteRottUser(int $userId): void
	{
		$this->deleteUserAssignment('#__schiebenscheeten_user_rotts', 'access_rott_user', $userId);
	}

	public function deleteOfficerUser(int $userId): void
	{
		$this->deleteUserAssignment('#__schiebenscheeten_officer_users', 'access_officer_user', $userId);
	}

	public function deleteShootingUser(int $userId): void
	{
		$this->deleteUserAssignment('#__schiebenscheeten_shooting_users', 'access_shooting_user', $userId);
	}

	private function getUsers(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('id, name, username')
			->from($db->quoteName('#__users'))
			->where($db->quoteName('block') . ' = 0')
			->order($db->quoteName('name') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList('id') ?: [];
	}

	private function getRottOptions(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('id, title')
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('published') . ' = 1')
			->order($db->quoteName('ordering') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList('id') ?: [];
	}

	private function getCompetitions(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('code, title')
			->from($db->quoteName('#__schiebenscheeten_competitions'))
			->where($db->quoteName('published') . ' = 1')
			->order($db->quoteName('ordering') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList('code') ?: [];
	}

	private function getRottUsers(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'ur.*',
				'u.name',
				'u.username',
				'r.title AS rott_title',
			])
			->from($db->quoteName('#__schiebenscheeten_user_rotts', 'ur'))
			->join('INNER', $db->quoteName('#__users', 'u') . ' ON u.id = ur.user_id')
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = ur.rott_id')
			->order('r.ordering ASC, u.name ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function getShootingUsers(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'su.*',
				'u.name',
				'u.username',
				'c.title AS competition_title',
			])
			->from($db->quoteName('#__schiebenscheeten_shooting_users', 'su'))
			->join('INNER', $db->quoteName('#__users', 'u') . ' ON u.id = su.user_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_competitions', 'c') . ' ON c.code = su.competition_code')
			->order('u.name ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function getOfficerUsers(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'ou.*',
				'u.name',
				'u.username',
			])
			->from($db->quoteName('#__schiebenscheeten_officer_users', 'ou'))
			->join('INNER', $db->quoteName('#__users', 'u') . ' ON u.id = ou.user_id')
			->order('u.name ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function rottUserExists(int $userId): bool
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($db->quoteName('user_id') . ' = ' . (int) $userId);
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function loadRottUser(int $userId): ?object
	{
		return $this->loadUserAssignment('#__schiebenscheeten_user_rotts', $userId);
	}

	private function loadOfficerUser(int $userId): ?object
	{
		return $this->loadUserAssignment('#__schiebenscheeten_officer_users', $userId);
	}

	private function loadShootingUser(int $userId): ?object
	{
		return $this->loadUserAssignment('#__schiebenscheeten_shooting_users', $userId);
	}

	private function loadUserAssignment(string $table, int $userId): ?object
	{
		if ($userId <= 0) {
			return null;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName($table))
			->where($db->quoteName('user_id') . ' = ' . (int) $userId);
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	private function deleteUserAssignment(string $table, string $entityType, int $userId): void
	{
		if ($userId <= 0) {
			throw new \RuntimeException('Benutzer ist Pflicht.');
		}

		$before = $this->loadUserAssignment($table, $userId);

		if (!$before) {
			throw new \RuntimeException('Diese Benutzerzuordnung wurde nicht gefunden.');
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->delete($db->quoteName($table))
			->where($db->quoteName('user_id') . ' = ' . (int) $userId);
		$db->setQuery($query);
		$db->execute();
		$this->audit($entityType, $userId, 'delete', $before, null);
	}

	private function audit(string $entityType, int $entityId, string $action, mixed $before, mixed $after): void
	{
		$user = Factory::getApplication()->getIdentity();
		$db = $this->getDatabase();
		$log = (object) [
			'event_year' => null,
			'entity_type' => $entityType,
			'entity_id' => $entityId,
			'action' => $action,
			'before_json' => $before ? json_encode($before, JSON_UNESCAPED_UNICODE) : null,
			'after_json' => $after ? json_encode($after, JSON_UNESCAPED_UNICODE) : null,
			'created' => Factory::getDate()->toSql(),
			'created_by' => (int) ($user->id ?? 0),
		];
		$db->insertObject('#__schiebenscheeten_audit_log', $log);
	}

	private function shootingUserExists(int $userId): bool
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_shooting_users'))
			->where($db->quoteName('user_id') . ' = ' . (int) $userId);
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function officerUserExists(int $userId): bool
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_officer_users'))
			->where($db->quoteName('user_id') . ' = ' . (int) $userId);
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function normaliseRottRole(string $role): string
	{
		return in_array($role, ['registrar', 'registrar_admin', 'korporal', 'officer_rott'], true) ? $role : 'registrar';
	}
}
