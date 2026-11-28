<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    use HasFactory, \App\Traits\HasTranslations;

    protected array $translatable = ['name'];

    protected $guarded = ['id'];

    protected $fillable = ['email', 'name', 'locale', 'is_active', 'subscribed_at', 'unsubscribed_at'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'subscribed_at' => 'datetime',
            'unsubscribed_at' => 'datetime',
        ];
    }
}
