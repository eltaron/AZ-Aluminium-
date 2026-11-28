<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class GalleryItem extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, \App\Traits\HasTranslations;

    protected array $translatable = ['title', 'description'];

    protected $guarded = ['id'];

    protected $fillable = [
        'project_id', 'product_id', 'title', 'description', 'category',
        'sort_order', 'is_featured', 'is_active', 'show_on_homepage'
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'show_on_homepage' => 'boolean',
            'gallery_images' => 'array',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $item) {
            if ($item->sort_order === null) {
                $item->sort_order = (int) self::where('project_id', $item->project_id)->max('sort_order') + 1;
            }
        });
    }

    public function project() { return $this->belongsTo(Project::class); }
    public function product() { return $this->belongsTo(Product::class); }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery_images');
        $this->addMediaCollection('gallery_thumbnails')->singleFile();
    }
}
