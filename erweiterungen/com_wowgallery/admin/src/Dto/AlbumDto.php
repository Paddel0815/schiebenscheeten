<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Dto;

defined('_JEXEC') or die;

readonly class AlbumDto
{
    public int $id;
    public ?int $parent_id;
    public string $title;
    public string $sub_title;
    public string $alias;
    public string $description;
    public string $folder_path;
    public string $cover_image;
    public int $cover_auto;
    
    // Cascading Settings
    public ?string $param_layout;
    public ?string $param_image_format;
    public ?int $param_quality_jpg;
    public ?int $param_quality_webp;
    public ?int $param_quality_avif;
    public ?int $param_columns;
    public ?int $param_columns_tablet;
    public ?int $param_columns_mobile;
    public ?int $param_row_height;
    public ?string $param_size;
    public ?int $param_lightbox;
    public ?string $param_lightbox_effect;
    public ?int $param_lightbox_duration;
    public ?string $param_hover_effect;
    public ?string $param_captions;
    public ?string $param_color_bg;
    public ?string $param_color_text_below;
    public ?string $param_color_bg_overlay;
    public ?string $param_color_text_overlay;
    public ?int $param_download;
    public ?int $param_watermark;
    public ?string $watermark_image;
    public ?string $watermark_text;
    public ?int $watermark_opacity;
    public ?int $param_keyboard;
    public ?string $param_order;
    public ?string $param_pagination;
    public ?int $param_limit;
    public ?int $param_step;
    public ?int $param_social_share;
    public ?string $password;
    public ?string $smart_filter;
    
    public int $published;
    public int $ordering;

    public function __construct(array $data = [])
    {
        $this->id = (int) ($data['id'] ?? 0);
        $this->parent_id = !empty($data['parent_id']) ? (int) $data['parent_id'] : null;
        $this->title = trim($data['title'] ?? '');
        $this->sub_title = trim($data['sub_title'] ?? '');
        $this->alias = trim($data['alias'] ?? '');
        $this->description = $data['description'] ?? '';
        $this->folder_path = $data['folder_path'] ?? '';
        $this->cover_image = $data['cover_image'] ?? '';
        $this->cover_auto = isset($data['cover_auto']) ? (int) $data['cover_auto'] : 1;
        
        $this->published = isset($data['published']) ? (int) $data['published'] : 1;
        $this->ordering = isset($data['ordering']) && $data['ordering'] !== '' ? max(1, (int) $data['ordering']) : 1;

        // Nullable param bindings
        $nullableStrings = [
            'param_layout', 'param_image_format', 'param_size', 'param_lightbox_effect',
            'param_hover_effect', 'param_captions', 'param_color_bg', 'param_color_text_below',
            'param_color_bg_overlay', 'param_color_text_overlay', 'param_order', 'param_pagination',
            'watermark_image', 'watermark_text', 'password', 'smart_filter'
        ];
        
        foreach ($nullableStrings as $field) {
            if (isset($data[$field]) && $data[$field] !== '') {
                $this->{$field} = (string) $data[$field];
            } else {
                $this->{$field} = null;
            }
        }

        $nullableInts = [
            'param_quality_jpg', 'param_quality_webp', 'param_quality_avif', 'param_columns',
            'param_columns_tablet', 'param_columns_mobile', 'param_row_height',
            'param_lightbox', 'param_lightbox_duration', 'param_download', 'param_watermark',
            'watermark_opacity', 'param_keyboard', 'param_limit', 'param_step', 'param_social_share'
        ];

        foreach ($nullableInts as $field) {
            if (isset($data[$field]) && $data[$field] !== '') {
                $this->{$field} = (int) $data[$field];
            } else {
                $this->{$field} = null;
            }
        }
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), function($value) {
            return $value !== null;
        });
    }
}
