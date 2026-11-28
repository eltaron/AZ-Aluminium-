<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory, \App\Traits\HasTranslations;

    protected array $translatable = ['reply'];

    protected $guarded = ['id'];

    protected $fillable = [
        'name', 'email', 'phone', 'company', 'subject',
        'message', 'is_read', 'replied_at', 'reply', 'replied_by'
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'replied_at' => 'datetime',
        ];
    }

    public function scopeUnread($query) { return $query->where('is_read', false); }
    public function repliedBy() { return $this->belongsTo(User::class, 'replied_by'); }
}
