<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectMilestone extends Model
{
    use HasFactory, \App\Traits\HasTranslations;

    protected array $translatable = ['title', 'description'];

    protected $guarded = ['id'];

    protected $fillable = [
        'project_id', 'title', 'description', 'due_date',
        'completed_date', 'status', 'sort_order'
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'completed_date' => 'date',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $milestone) {
            if ($milestone->sort_order === null) {
                $milestone->sort_order = (int) self::where('project_id', $milestone->project_id)->max('sort_order') + 1;
            }
        });
    }

    public function project() { return $this->belongsTo(Project::class); }
}
