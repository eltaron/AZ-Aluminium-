<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class TeamMember extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, \App\Traits\HasTranslations;

    protected array $translatable = ['position', 'bio'];

    protected $guarded = ['id'];

    protected $fillable = ['name', 'position', 'bio', 'email', 'phone', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('profile_photos')->singleFile();
    }
}
