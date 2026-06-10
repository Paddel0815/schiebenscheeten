<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

\defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use Joomla\CMS\Factory;

class SmartAlbumSyncService
{
    private DatabaseInterface $db;

    public function __construct(DatabaseInterface $db = null)
    {
        $this->db = $db ?: Factory::getContainer()->get(DatabaseInterface::class);
    }

    /**
     * Executes the smart filter logic and updates #__wowgallery_smart_album_images
     *
     * @param object $album The smart album object
     * @return int Number of images matched
     */
    public function sync(object $album): int
    {
        if (!empty($album->folder_path) || empty($album->smart_filter)) {
            return 0; // Not a smart album
        }

        $filter = json_decode($album->smart_filter, true);
        if (!$filter) {
            return 0;
        }

        // Start transaction
        $this->db->transactionStart();
        try {
            // Delete old pivot entries for this album
            $query = $this->db->getQuery(true)
                ->delete($this->db->quoteName('#__wowgallery_smart_album_images'))
                ->where($this->db->quoteName('smart_album_id') . ' = ' . (int) $album->id);
            $this->db->setQuery($query)->execute();

            // Build dynamic query based on filter
            $selectQuery = $this->db->getQuery(true)
                ->select($this->db->quoteName('id'))
                ->from($this->db->quoteName('#__wowgallery_images'))
                ->where($this->db->quoteName('album_id') . ' != ' . (int) $album->id);

            // Apply filters
            if (!empty($filter['tags'])) {
                // To filter by tags, we join the image_tags table
                $selectQuery->join('INNER', $this->db->quoteName('#__wowgallery_image_tags', 'it') . ' ON it.image_id = id')
                    ->where('it.tag_id IN (' . implode(',', array_map('intval', $filter['tags'])) . ')');
            }

            if (!empty($filter['min_size'])) {
                $selectQuery->where($this->db->quoteName('file_size') . ' >= ' . (int) $filter['min_size']);
            }

            if (!empty($filter['orientation'])) {
                // basic aspect ratio check
                if ($filter['orientation'] === 'landscape') {
                    $selectQuery->where($this->db->quoteName('width') . ' > ' . $this->db->quoteName('height'));
                } elseif ($filter['orientation'] === 'portrait') {
                    $selectQuery->where($this->db->quoteName('height') . ' > ' . $this->db->quoteName('width'));
                }
            }

            // Exclude smart albums from the search pool (prevent recursion)
            $selectQuery->join('INNER', $this->db->quoteName('#__wowgallery_albums', 'a') . ' ON a.id = album_id')
                ->where($this->db->quoteName('a.folder_path') . ' IS NOT NULL')
                ->where($this->db->quoteName('a.folder_path') . ' != ' . $this->db->quote(''));

            // Insert into pivot
            $insertQuery = $this->db->getQuery(true)
                ->insert($this->db->quoteName('#__wowgallery_smart_album_images'))
                ->columns([$this->db->quoteName('smart_album_id'), $this->db->quoteName('image_id')]);
            
            $this->db->setQuery($selectQuery);
            $imageIds = $this->db->loadColumn() ?: [];
            
            $count = 0;
            if (!empty($imageIds)) {
                $values = [];
                foreach ($imageIds as $imgId) {
                    $values[] = (int) $album->id . ', ' . (int) $imgId;
                    $count++;
                }
                
                // Batch insert
                $chunks = array_chunk($values, 100);
                foreach ($chunks as $chunk) {
                    $iq = clone $insertQuery;
                    $iq->values($chunk);
                    $this->db->setQuery($iq)->execute();
                }
            }

            $this->db->transactionCommit();
            return $count;
        } catch (\Throwable $e) {
            $this->db->transactionRollback();
            throw $e;
        }
    }
}

