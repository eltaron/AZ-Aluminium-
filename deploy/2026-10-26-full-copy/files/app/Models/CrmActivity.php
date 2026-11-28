<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CrmActivity extends Model
{
    public const TYPES = [
        'note' => 'Note',
        'call' => 'Call',
        'meeting' => 'Meeting',
        'follow_up' => 'Follow-up',
        'quote' => 'Quote',
        'email' => 'Email',
        'task' => 'Task',
    ];

    protected $fillable = [
        'customer_id', 'crm_stage_id', 'type', 'title', 'notes',
        'quote_id', 'appointment_id', 'user_id', 'due_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(CrmStage::class, 'crm_stage_id');
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst((string) $this->type);
    }

    public function isPending(): bool
    {
        return $this->completed_at === null;
    }
}