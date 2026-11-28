<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class HeroSlider extends Model implements HasMedia
{
    use InteractsWithMedia, \App\Traits\HasTranslations;

    protected array $translatable = ['title', 'subtitle', 'description', 'tag', 'btn_text'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'media_type' => 'string',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('hero_images')->singleFile();
        $this->addMediaCollection('hero_videos')->singleFile();
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('hero-lg')
            ->width(1920)
            ->height(1080)
            ->sharpen(10)
            ->nonQueued();
    }

    public function heroImageUrl(): string
    {
        return $this->getFirstMediaUrl('hero_images', 'hero-lg')
            ?: $this->getFirstMediaUrl('hero_images')
            ?: $this->image
            ?: '';
    }

    public function heroVideoUrl(): string
    {
        return $this->getFirstMediaUrl('hero_videos') ?: '';
    }

    public function heroMediaType(): string
    {
        return $this->media_type === 'video' ? 'video' : 'image';
    }
}
