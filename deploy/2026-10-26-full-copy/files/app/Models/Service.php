<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Service extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, \App\Traits\HasTranslations;

    protected array $translatable = ['name', 'description'];

    protected $guarded = ['id'];

    protected $fillable = ['name', 'slug', 'description', 'icon', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        // The slug column is required; generate it from the name when the admin leaves it empty.
        static::saving(function (Service $service) {
            if (filled($service->slug)) {
                return;
            }
            $base = \Illuminate\Support\Str::slug((string) $service->getTranslation('name', 'en')) ?: 'service';
            $slug = $base;
            for ($i = 2; static::where('slug', $slug)->whereKeyNot($service->getKey())->exists(); $i++) {
                $slug = $base . '-' . $i;
            }
            $service->slug = $slug;
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('service_images')->singleFile();
    }
}
