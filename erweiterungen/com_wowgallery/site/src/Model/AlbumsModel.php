<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;
use Joomla\Database\ParameterType;

class AlbumsModel extends ListModel
{
    public function __construct($config = [])
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = [
                'id', 'a.id',
                'title', 'a.title',
                'ordering', 'a.ordering',
            ];
        }
        parent::__construct($config);
    }

    protected function populateState($ordering = null, $direction = null)
    {
        $app = Factory::getApplication();
        $params = $app->getParams();
        $this->setState('params', $params);

        // Filters from menu item
        $this->setState('filter.album_ids', $params->get('filter_album_ids', []));
        $this->setState('filter.parent_id', $params->get('filter_parent_id', ''));

        parent::populateState('a.ordering', 'asc');
    }

    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $user = Factory::getUser();
        $groups = $user->getAuthorisedViewLevels();

        $query = $db->createQuery()
            ->select('a.*')
            ->from($db->quoteName('#__wowgallery_albums', 'a'))
            ->where($db->quoteName('a.published') . ' = 1')
            ->whereIn($db->quoteName('a.access'), $groups);

        $albumIds = $this->getState('filter.album_ids');
        if (!empty($albumIds) && is_array($albumIds)) {
            $albumIds = array_map('intval', $albumIds);
            $query->whereIn($db->quoteName('a.id'), $albumIds);
        }

        $parentId = $this->getState('filter.parent_id');
        if ($parentId !== '' && $parentId !== null) {
            $query->where($db->quoteName('a.parent_id') . ' = :parentId')
                  ->bind(':parentId', $parentId, ParameterType::INTEGER);
        }

        // Subquery for image count (only published images)
        $subQuery = $db->createQuery()
            ->select('COUNT(*)')
            ->from($db->quoteName('#__wowgallery_images'))
            ->where($db->quoteName('album_id') . ' = ' . $db->quoteName('a.id'))
            ->where($db->quoteName('published') . ' = 1');
            
        $query->select('(' . (string) $subQuery . ') AS image_count');

        $query->order($db->quoteName($this->getState('list.ordering', 'a.ordering')) . ' ' . $this->getState('list.direction', 'ASC'));

        return $query;
    }
}
