<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Testimonial extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, \App\Traits\HasTranslations;

    protected array $translatable = ['content'];

    protected $guarded = ['id'];

    protected $fillable = ['customer_name', 'company', 'content', 'rating', 'is_active'];

    protected function casts(): array
    {
        return ['rating' => 'integer', 'is_active' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('company_logos')->singleFile();
    }
}
