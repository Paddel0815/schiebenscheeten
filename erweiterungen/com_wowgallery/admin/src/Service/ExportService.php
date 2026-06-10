<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

\defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use Joomla\CMS\Factory;

class ExportService
{
    private DatabaseInterface $db;

    public function __construct(DatabaseInterface $db)
    {
        $this->db = $db;
    }

    public function generateExport(): string
    {
        $data = [
            'meta' => [
                'version' => '1.0',
                'exported_at' => (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d\TH:i:s\Z'),
                'joomla_version' => (new \Joomla\CMS\Version)->getShortVersion()
            ],
            'albums' => $this->getAlbums(),
            'tags' => $this->getTags(),
            'images' => $this->getImages(),
            'image_tags' => $this->getImageTags(),
            // smart_album_images is intentionally omitted (B5-06)
        ];

        $data['meta']['total_albums'] = count($data['albums']);
        $data['meta']['total_images'] = count($data['images']);

        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function getAlbums(): array
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName('#__wowgallery_albums'));
        $this->db->setQuery($query);
        $albums = $this->db->loadAssocList();

        // Mask passwords
        foreach ($albums as &$album) {
            if (!empty($album['password'])) {
                $album['password'] = '[PROTECTED]';
            }
        }

        return $albums;
    }

    private function getTags(): array
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName('#__wowgallery_tags'));
        $this->db->setQuery($query);
        return $this->db->loadAssocList();
    }

    private function getImages(): array
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName('#__wowgallery_images'));
        $this->db->setQuery($query);
        return $this->db->loadAssocList();
    }

    private function getImageTags(): array
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName('#__wowgallery_image_tags'));
        $this->db->setQuery($query);
        return $this->db->loadAssocList();
    }
}
