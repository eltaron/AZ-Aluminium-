<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Page extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, \App\Traits\HasTranslations;

    protected array $translatable = ['title', 'meta_title', 'content', 'meta_description'];

    protected $guarded = ['id'];

    protected $fillable = [
        'slug', 'title', 'content', 'meta_title',
        'meta_description', 'template', 'sort_order', 'is_active'
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('page_image')->singleFile();
    }
}
