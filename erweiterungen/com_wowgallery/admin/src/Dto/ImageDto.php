<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Dto;

defined('_JEXEC') or die;

readonly class ImageDto
{
    public int $id;
    public int $album_id;
    public string $filename;
    public string $title;
    public string $description;
    public ?int $width;
    public ?int $height;
    public ?int $filesize;
    public ?string $mime_type;
    public ?string $exif_date_taken;
    public ?string $exif_camera;
    public ?int $exif_orientation;
    public int $published;
    public int $ordering;

    public function __construct(array $data = [])
    {
        $this->id = (int) ($data['id'] ?? 0);
        $this->album_id = (int) ($data['album_id'] ?? 0);
        $this->filename = trim($data['filename'] ?? '');
        $this->title = trim($data['title'] ?? '');
        $this->description = $data['description'] ?? '';
        
        $this->width = isset($data['width']) && $data['width'] !== '' ? (int) $data['width'] : null;
        $this->height = isset($data['height']) && $data['height'] !== '' ? (int) $data['height'] : null;
        $this->filesize = isset($data['filesize']) && $data['filesize'] !== '' ? (int) $data['filesize'] : null;
        
        $this->mime_type = !empty($data['mime_type']) ? (string) $data['mime_type'] : null;
        $this->exif_date_taken = !empty($data['exif_date_taken']) ? (string) $data['exif_date_taken'] : null;
        $this->exif_camera = !empty($data['exif_camera']) ? (string) $data['exif_camera'] : null;
        $this->exif_orientation = isset($data['exif_orientation']) && $data['exif_orientation'] !== '' ? (int) $data['exif_orientation'] : null;

        $this->published = isset($data['published']) ? (int) $data['published'] : 1;
        $this->ordering = isset($data['ordering']) && $data['ordering'] !== '' ? max(1, (int) $data['ordering']) : 1;
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), function($value) {
            return $value !== null;
        });
    }
}
