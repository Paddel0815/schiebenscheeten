<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

\defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;

class ImportService
{
    private const ALLOWED_ALBUM_COLUMNS = ['title', 'alias', 'description', 'folder_path', 'password', 'smart_filter', 'param_columns_tablet', 'param_columns_mobile', 'param_quality_avif', 'published', 'ordering', 'created', 'created_by', 'modified', 'modified_by'];
    private const ALLOWED_TAG_COLUMNS = ['title', 'alias', 'published'];
    private const ALLOWED_IMAGE_COLUMNS = ['album_id', 'filename', 'title', 'description', 'width', 'height', 'filesize', 'mimetype', 'exifdatetaken', 'exifcamera', 'exiforientation', 'published', 'ordering', 'sourcehash', 'syncstatus', 'created', 'created_by', 'modified', 'modified_by'];

    private DatabaseInterface $db;
    private SyncQueueRepository $queueRepo;
    private AlbumPolicyService $policyService;

    public function __construct(DatabaseInterface $db, SyncQueueRepository $queueRepo, AlbumPolicyService $policyService)
    {
        $this->db = $db;
        $this->queueRepo = $queueRepo;
        $this->policyService = $policyService;
    }

    public function execute(array $data): array
    {
        $this->db->transactionStart();

        try {
            $albumMap = $this->importAlbums($data['albums'] ?? []);
            $tagMap   = $this->importTags($data['tags'] ?? []);
            $imageMap = $this->importImages($data['images'] ?? [], $albumMap);
            
            $this->importImageTags($data['image_tags'] ?? [], $imageMap, $tagMap);
            
            $this->db->transactionCommit();
            
            return [
                'success' => true,
                'albums_imported' => count($albumMap),
                'images_imported' => count($imageMap),
                'tags_imported'   => count($tagMap)
            ];
        } catch (\Throwable $e) {
            $this->db->transactionRollback();
            throw $e;
        }
    }

    private function importAlbums(array $albums): array
    {
        $map = []; // old_id => new_id
        
        foreach ($albums as $albumData) {
            $oldId = $albumData['id'];
            unset($albumData['id']); // We don't insert old ID
            
            // Do not override password if it is masked or empty
            if (isset($albumData['password']) && $albumData['password'] === '[PROTECTED]') {
                unset($albumData['password']);
            }
            
            $isSmart = empty($albumData['folder_path']) && !empty($albumData['smart_filter']);
            
            // Match
            $query = $this->db->getQuery(true)->select('id')->from($this->db->quoteName('#__wowgallery_albums'));
            
            if ($isSmart) {
                $query->where($this->db->quoteName('title') . ' = ' . $this->db->quote($albumData['title']))
                      ->where($this->db->quoteName('smart_filter') . ' IS NOT NULL')
                      ->where('(' . $this->db->quoteName('folder_path') . ' IS NULL OR ' . $this->db->quoteName('folder_path') . ' = "")');
            } else {
                $query->where($this->db->quoteName('folder_path') . ' = ' . $this->db->quote($albumData['folder_path']));
            }
            
            $this->db->setQuery($query);
            $existingId = $this->db->loadResult();
            
            if ($existingId) {
                // Update
                $albumData = $this->policyService->applyPolicies($albumData, false);
                $updateQuery = $this->db->getQuery(true)->update($this->db->quoteName('#__wowgallery_albums'));
                foreach ($albumData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_ALBUM_COLUMNS, true)) continue;
                    $updateQuery->set($this->db->quoteName($k) . ' = ' . ($v === null ? 'NULL' : $this->db->quote($v)));
                }
                $updateQuery->where($this->db->quoteName('id') . ' = ' . (int) $existingId);
                $this->db->setQuery($updateQuery)->execute();
                
                $map[$oldId] = (int) $existingId;
            } else {
                // Insert
                $albumData = $this->policyService->applyPolicies($albumData, true);
                $insertQuery = $this->db->getQuery(true)->insert($this->db->quoteName('#__wowgallery_albums'));
                $columns = [];
                $values = [];
                foreach ($albumData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_ALBUM_COLUMNS, true)) continue;
                    $columns[] = $this->db->quoteName($k);
                    $values[]  = $v === null ? 'NULL' : $this->db->quote($v);
                }
                $insertQuery->columns($columns)->values(implode(',', $values));
                $this->db->setQuery($insertQuery)->execute();
                
                $map[$oldId] = (int) $this->db->insertid();
            }
            
            // If smart album, queue a sync job to recalculate smart_album_images
            if ($isSmart) {
                $this->queueRepo->addSmartAlbumJob($map[$oldId]);
            }
        }
        
        return $map;
    }

    private function importTags(array $tags): array
    {
        $map = [];
        
        foreach ($tags as $tagData) {
            $oldId = $tagData['id'];
            unset($tagData['id']);
            
            $query = $this->db->getQuery(true)
                ->select('id')
                ->from($this->db->quoteName('#__wowgallery_tags'))
                ->where($this->db->quoteName('alias') . ' = ' . $this->db->quote($tagData['alias']));
            $this->db->setQuery($query);
            $existingId = $this->db->loadResult();
            
            if ($existingId) {
                $updateQuery = $this->db->getQuery(true)->update($this->db->quoteName('#__wowgallery_tags'));
                foreach ($tagData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_TAG_COLUMNS, true)) continue;
                    $updateQuery->set($this->db->quoteName($k) . ' = ' . ($v === null ? 'NULL' : $this->db->quote($v)));
                }
                $updateQuery->where($this->db->quoteName('id') . ' = ' . (int) $existingId);
                $this->db->setQuery($updateQuery)->execute();
                
                $map[$oldId] = (int) $existingId;
            } else {
                $insertQuery = $this->db->getQuery(true)->insert($this->db->quoteName('#__wowgallery_tags'));
                $columns = [];
                $values = [];
                foreach ($tagData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_TAG_COLUMNS, true)) continue;
                    $columns[] = $this->db->quoteName($k);
                    $values[]  = $v === null ? 'NULL' : $this->db->quote($v);
                }
                $insertQuery->columns($columns)->values(implode(',', $values));
                $this->db->setQuery($insertQuery)->execute();
                
                $map[$oldId] = (int) $this->db->insertid();
            }
        }
        
        return $map;
    }

    private function importImages(array $images, array $albumMap): array
    {
        $map = [];
        
        foreach ($images as $imageData) {
            $oldId = $imageData['id'];
            $oldAlbumId = $imageData['album_id'];
            
            if (!isset($albumMap[$oldAlbumId])) {
                continue; // Album not imported
            }
            
            $newAlbumId = $albumMap[$oldAlbumId];
            unset($imageData['id']);
            $imageData['album_id'] = $newAlbumId;
            
            $query = $this->db->getQuery(true)
                ->select('id')
                ->from($this->db->quoteName('#__wowgallery_images'))
                ->where($this->db->quoteName('album_id') . ' = ' . (int) $newAlbumId)
                ->where($this->db->quoteName('filename') . ' = ' . $this->db->quote($imageData['filename']));
            $this->db->setQuery($query);
            $existingId = $this->db->loadResult();
            
            if ($existingId) {
                $updateQuery = $this->db->getQuery(true)->update($this->db->quoteName('#__wowgallery_images'));
                foreach ($imageData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_IMAGE_COLUMNS, true)) continue;
                    $updateQuery->set($this->db->quoteName($k) . ' = ' . ($v === null ? 'NULL' : $this->db->quote($v)));
                }
                $updateQuery->where($this->db->quoteName('id') . ' = ' . (int) $existingId);
                $this->db->setQuery($updateQuery)->execute();
                
                $map[$oldId] = (int) $existingId;
            } else {
                $insertQuery = $this->db->getQuery(true)->insert($this->db->quoteName('#__wowgallery_images'));
                $columns = [];
                $values = [];
                foreach ($imageData as $k => $v) {
                    if (!in_array($k, self::ALLOWED_IMAGE_COLUMNS, true)) continue;
                    $columns[] = $this->db->quoteName($k);
                    $values[]  = $v === null ? 'NULL' : $this->db->quote($v);
                }
                $insertQuery->columns($columns)->values(implode(',', $values));
                $this->db->setQuery($insertQuery)->execute();
                
                $map[$oldId] = (int) $this->db->insertid();
            }
        }
        
        return $map;
    }

    private function importImageTags(array $imageTags, array $imageMap, array $tagMap): void
    {
        foreach ($imageTags as $pivot) {
            $oldImageId = $pivot['image_id'];
            $oldTagId = $pivot['tag_id'];
            
            if (!isset($imageMap[$oldImageId]) || !isset($tagMap[$oldTagId])) {
                continue;
            }
            
            $newImageId = $imageMap[$oldImageId];
            $newTagId = $tagMap[$oldTagId];
            
            $query = $this->db->getQuery(true)
                ->select('COUNT(*)')
                ->from($this->db->quoteName('#__wowgallery_image_tags'))
                ->where($this->db->quoteName('image_id') . ' = ' . (int) $newImageId)
                ->where($this->db->quoteName('tag_id') . ' = ' . (int) $newTagId);
            $this->db->setQuery($query);
            
            if ((int) $this->db->loadResult() === 0) {
                $insertQuery = $this->db->getQuery(true)
                    ->insert($this->db->quoteName('#__wowgallery_image_tags'))
                    ->columns([$this->db->quoteName('image_id'), $this->db->quoteName('tag_id')])
                    ->values((int) $newImageId . ', ' . (int) $newTagId);
                $this->db->setQuery($insertQuery)->execute();
            }
        }
    }
}
