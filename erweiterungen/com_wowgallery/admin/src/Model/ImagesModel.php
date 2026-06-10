<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;

class ImagesModel extends ListModel
{
    public function __construct($config = array())
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = array(
                'id', 'a.id',
                'title', 'a.title',
                'filename', 'a.filename',
                'published', 'a.published',
                'ordering', 'a.ordering',
                'album_id', 'a.album_id',
                'created', 'a.created'
            );
        }

        parent::__construct($config);
    }

    protected function populateState($ordering = null, $direction = null)
    {
        $search = $this->getUserStateFromRequest($this->context . '.filter.search', 'filter_search');
        $this->setState('filter.search', $search);

        $albumId = $this->getUserStateFromRequest($this->context . '.filter.album_id', 'filter_album_id');
        $this->setState('filter.album_id', $albumId);

        $published = $this->getUserStateFromRequest($this->context . '.filter.published', 'filter_published', '');
        $this->setState('filter.published', $published);

        parent::populateState('a.album_id, a.ordering', 'ASC');
    }

    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        $query->select(
            $this->getState(
                'list.select',
                'a.id, a.album_id, a.filename, a.title, a.published, a.ordering, a.created, a.filesize, a.width, a.height, a.mime_type, ' .
                'al.title as album_title'
            )
        );

        $query->from($db->quoteName('#__wowgallery_images', 'a'));
        $query->join('LEFT', $db->quoteName('#__wowgallery_albums', 'al') . ' ON al.id = a.album_id');

        // Filter by album
        $albumId = $this->getState('filter.album_id');
        if (is_numeric($albumId)) {
            $query->where($db->quoteName('a.album_id') . ' = :album_id')
                  ->bind(':album_id', $albumId, ParameterType::INTEGER);
        }

        // Filter by published state
        $published = $this->getState('filter.published');
        if (is_numeric($published)) {
            $query->where($db->quoteName('a.published') . ' = :published')
                  ->bind(':published', $published, ParameterType::INTEGER);
        } elseif ($published === '') {
            $query->where($db->quoteName('a.published') . ' IN (0, 1)');
        }

        // Filter by search
        $search = $this->getState('filter.search');
        if (!empty($search)) {
            $search = '%' . strtolower($search) . '%';
            $query->where('(' . $db->quoteName('a.title') . ' LIKE :search1 OR ' . $db->quoteName('a.filename') . ' LIKE :search2)')
                  ->bind(':search1', $search)
                  ->bind(':search2', $search);
        }

        $query->order($db->escape($this->getState('list.ordering', 'a.album_id')) . ' ' . $db->escape($this->getState('list.direction', 'ASC')));
        if ($this->getState('list.ordering', 'a.album_id') === 'a.album_id') {
            $query->order($db->quoteName('a.ordering') . ' ASC');
        }

        return $query;
    }
}
