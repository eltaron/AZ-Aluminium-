<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ProjectStage extends Model
{
    use HasFactory, \App\Traits\HasTranslations;

    protected array $translatable = ['label', 'description'];

    protected $guarded = ['id'];

    protected $fillable = [
        'project_id', 'key', 'label', 'description', 'status',
        'assigned_to', 'started_at', 'completed_at', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $stage) {
            if (! $stage->key) {
                $base = Str::slug($stage->label ?? 'stage', '_');
                if ($base === '') {
                    $base = 'stage';
                }

                $key = $base;
                $suffix = 2;
                while (self::where('project_id', $stage->project_id)->where('key', $key)->exists()) {
                    $key = $base . '_' . $suffix;
                    $suffix++;
                }

                $stage->key = $key;
            }

            if ($stage->sort_order === null) {
                $stage->sort_order = (int) self::where('project_id', $stage->project_id)->max('sort_order') + 1;
            }
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function durationDays(): ?float
    {
        if (!$this->started_at) {
            return null;
        }

        $end = $this->completed_at ?? now();

        return round(max(0, $end->diffInDays($this->started_at)), 1);
    }

    public function isActive(): bool
    {
        return $this->status === 'in_progress';
    }
}
