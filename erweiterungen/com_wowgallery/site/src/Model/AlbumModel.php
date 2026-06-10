<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ItemModel;
use Joomla\CMS\Factory;
use Joomla\Database\ParameterType;

class AlbumModel extends ItemModel
{
    protected function populateState()
    {
        $app = Factory::getApplication();
        $params = $app->getParams();
        $this->setState('params', $params);

        // Get ID from URL or menu item parameter
        $id = $app->input->getInt('id', 0);
        if (!$id) {
            $id = $params->get('album_id', 0);
        }
        $this->setState('album.id', $id);
    }

    public function getItem($id = null)
    {
        if ($id === null) {
            $id = $this->getState('album.id');
        }
        if (!$id) {
            return null;
        }

        $user = Factory::getUser();
        $groups = $user->getAuthorisedViewLevels();

        $db = $this->getDatabase();
        $query = $db->createQuery()
            ->select('*')
            ->from($db->quoteName('#__wowgallery_albums'))
            ->where($db->quoteName('id') . ' = :id')
            ->where($db->quoteName('published') . ' = 1')
            ->whereIn($db->quoteName('access'), $groups)
            ->bind(':id', $id, ParameterType::INTEGER);

        $db->setQuery($query);
        return $db->loadObject();
    }

    public function getImages(object $album, object $settings, int $cursor = 0, int $limitOverride = 0): array
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('i.*')
            ->from($db->quoteName('#__wowgallery_images', 'i'));
            
        if (empty($album->folder_path) && !empty($album->smart_filter)) {
            $query->join('INNER', $db->quoteName('#__wowgallery_smart_album_images', 'sai') . ' ON i.id = sai.image_id')
                ->where($db->quoteName('sai.smart_album_id') . ' = ' . (int) $album->id);
        } else {
            $query->where($db->quoteName('i.album_id') . ' = ' . (int) $album->id);
        }
            
        $query->where($db->quoteName('i.published') . ' = 1');

        if ($cursor > 0) {
            $query->where($db->quoteName('i.id') . ' > ' . (int) $cursor);
        }

        $order = $settings->order ?? 'ordering';
        switch ($order) {
            case 'filename':
                $query->order($db->quoteName('i.filename') . ' ASC');
                break;
            case 'date_taken':
                $query->order('COALESCE(' . $db->quoteName('i.exif_date_taken') . ', ' . $db->quoteName('i.created') . ') ASC');
                break;
            case 'created':
                $query->order($db->quoteName('i.created') . ' ASC');
                break;
            case 'title':
                $query->order($db->quoteName('i.title') . ' ASC');
                break;
            case 'random':
                // Will shuffle in PHP later or if cursor, just order by ID
                if ($cursor > 0) {
                    $query->order($db->quoteName('i.id') . ' ASC');
                }
                break;
            default:
                $query->order($db->quoteName('i.ordering') . ' ASC');
                break;
        }

        $limit = $limitOverride > 0 ? $limitOverride : (int) ($settings->limit ?? 0);
        $maxLimit = 1000;
        
        if ($limit > 0 && $limit < $maxLimit) {
            $db->setQuery($query, 0, $limit);
        } else {
            $db->setQuery($query, 0, $maxLimit);
        }

        $images = $db->loadObjectList() ?: [];

        if ($order === 'random' && $cursor == 0 && !empty($images)) {
            shuffle($images);
            if ($limit > 0 && $limit < $maxLimit) {
                $images = array_slice($images, 0, $limit);
            }
        }

        // Query 2: Fetch Derivatives
        if (!empty($images)) {
            $factory = new \ITServiceHarpstedt\Component\WowGallery\Site\Service\MediaViewModelFactory();
            $isProtected = !empty($album->password);
            $images = $factory->createFromImages($images, $settings, $isProtected);
        }

        return $images;
    }
}
