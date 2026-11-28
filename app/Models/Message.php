<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array { return ['metadata' => 'json', 'payload' => 'json']; }

    public function conversation() { return $this->belongsTo(Conversation::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
}
