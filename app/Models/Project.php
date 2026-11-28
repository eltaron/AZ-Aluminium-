<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Project extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, \App\Traits\HasTranslations;

    protected array $translatable = ['name', 'description', 'notes', 'challenge', 'solution', 'result', 'technical_specs', 'features'];

    protected $guarded = ['id'];

    protected $fillable = [
        'order_id',
        'quote_id',
        'customer_id',
        'name',
        'status',
        'progress',
        'priority',
        'location',
        'show_on_homepage',
        'description',
        'start_date',
        'end_date',
        'notes',
        'assigned_to',
        'technical_specs',
        'features',
        'challenge',
        'solution',
        'result',
        'tasks'
    ];

    protected function casts(): array
    {
        return [
            'progress' => 'integer',
            'show_on_homepage' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
            'project_photos' => 'array',
            'project_documents' => 'array',
            'technical_specs' => 'array',
            'features' => 'array',
            'tasks' => 'array',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function quote()
    {
        return $this->belongsTo(Quote::class);
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function milestones()
    {
        return $this->hasMany(ProjectMilestone::class);
    }
    public function stages()
    {
        return $this->hasMany(ProjectStage::class);
    }
    public function activities()
    {
        return $this->hasMany(ProjectActivity::class);
    }
    public function galleryItems()
    {
        return $this->hasMany(GalleryItem::class);
    }
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    protected static function booted(): void
    {
        static::created(function (Project $project) {
            \App\Support\ProjectLifecycle::logActivity($project, 'created', 'Project created');
        });

        static::updated(function (Project $project) {
            foreach (['status', 'progress', 'assigned_to', 'priority', 'location'] as $field) {
                $old = $project->getOriginal($field);
                $new = $project->{$field};

                if ($old == $new) {
                    continue;
                }

                $action = $field === 'status' ? 'status_changed' : ($field === 'progress' ? 'progress_changed' : $field . '_changed');

                \App\Support\ProjectLifecycle::logActivity(
                    $project,
                    $action,
                    ucwords(str_replace('_', ' ', $field)) . ' changed',
                    null,
                    is_null($old) ? null : (string) $old,
                    is_null($new) ? null : (string) $new,
                );
            }
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('project_photos');
        $this->addMediaCollection('project_documents');
    }

    public function getImageAttribute(): ?string
    {
        return $this->getFirstMediaUrl('project_photos')
            ?: $this->galleryItems
                ->filter(fn ($g) => $g->getFirstMediaUrl('gallery_images'))
                ->first()?->getFirstMediaUrl('gallery_images')
            ?: null;
    }

    public function getCoverImageAttribute(): ?string
    {
        return $this->image
            ?? $this->galleryItems->filter(fn($g) => $g->getFirstMediaUrl('gallery_images'))->first()?->getFirstMediaUrl('gallery_images');
    }

    public function getDaysLeftAttribute(): ?int
    {
        if (! $this->end_date) {
            return null;
        }

        return max(0, (int) now()->startOfDay()->diffInDays($this->end_date->startOfDay(), false));
    }
}
