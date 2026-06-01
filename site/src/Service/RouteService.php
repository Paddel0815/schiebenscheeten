<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;

class RouteService
{
	private const OPTION = 'com_schiebenscheeten';

	public static function itemId(?int $preferred = null): int
	{
		if ($preferred && $preferred > 0) {
			return $preferred;
		}

		$app = Factory::getApplication();
		$inputItemId = $app->input->getInt('Itemid', 0);

		if ($inputItemId > 0) {
			return $inputItemId;
		}

		$menu = method_exists($app, 'getMenu') ? $app->getMenu() : null;

		if (!$menu) {
			return 0;
		}

		$active = $menu->getActive();

		if (self::isComponentItem($active)) {
			return (int) $active->id;
		}

		if (method_exists($menu, 'getMenu')) {
			foreach ($menu->getMenu() as $item) {
				if (self::isComponentItem($item)) {
					return (int) $item->id;
				}
			}
		}

		return 0;
	}

	public static function itemIdQuery(?int $itemId = null): string
	{
		$itemId = self::itemId($itemId);

		return $itemId > 0 ? '&Itemid=' . $itemId : '';
	}

	public static function withItemId(string $query, ?int $itemId = null): string
	{
		if (str_contains($query, 'Itemid=')) {
			return $query;
		}

		$itemId = self::itemId($itemId);

		if ($itemId <= 0) {
			return $query;
		}

		return $query . (str_contains($query, '?') ? '&' : '?') . 'Itemid=' . $itemId;
	}

	public static function route(string $query, bool $xhtml = true): string
	{
		return self::rootRelative(Route::_(self::withItemId($query), $xhtml));
	}

	public static function view(string $view, array $params = [], bool $xhtml = true): string
	{
		$query = array_merge(['option' => self::OPTION, 'view' => $view], $params);

		return self::route('index.php?' . http_build_query($query, '', '&'), $xhtml);
	}

	public static function participantEdit(int $id, bool $xhtml = true): string
	{
		return self::view('participantedit', ['id' => $id], $xhtml);
	}

	public static function participantEditBase(bool $xhtml = true): string
	{
		return self::view('participantedit', [], $xhtml);
	}

	private static function isComponentItem(?object $item): bool
	{
		if (!$item || empty($item->id)) {
			return false;
		}

		$query = is_array($item->query ?? null) ? $item->query : [];

		if (($query['option'] ?? '') === self::OPTION) {
			return true;
		}

		return str_contains((string) ($item->link ?? ''), 'option=' . self::OPTION);
	}

	private static function rootRelative(string $url): string
	{
		$url = trim($url);

		if ($url === '') {
			return $url;
		}

		$url = preg_replace('#^https?://index\.php(?=/|\?|$)#i', '/index.php', $url) ?? $url;
		$url = preg_replace('#^//index\.php(?=/|\?|$)#i', '/index.php', $url) ?? $url;
		$url = preg_replace('#^https?://[^/]+#i', '', $url) ?? $url;
		$url = preg_replace('#^//[^/]+#', '', $url) ?? $url;

		if ($url === '') {
			return '/';
		}

		if (str_starts_with($url, 'index.php')) {
			return '/' . $url;
		}

		return $url;
	}
}
