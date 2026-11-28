<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PdfSubmission extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'user_id',
        'customer_id',
        'pdf_type',
        'form_data',
        'language',
        'status',
        'project_id',
        'order_id',
    ];

    protected $casts = [
        'form_data' => 'array',
    ];

    /**
     * Legacy hard-coded types used as a fallback before the
     * form_definitions table has been seeded.
     */
    protected static array $legacyTypes = [
        'bestelformulier' => [
            'name' => 'Overkapping Bestelformulier',
            'file' => 'Bestelformulier.html',
            'description' => 'Canopy order form with customer details, dimensions, roof, profile color, LED, sides configuration.',
        ],
        'plisseegordijn' => [
            'name' => 'Plisségordijn Bestelformulier',
            'file' => 'Plisségordijn.html',
            'description' => 'Pleated curtain order form with dimensions, opening direction, profile, curtain color, and blackout options.',
        ],
        'plissehor' => [
            'name' => 'Plissé hor Bestelformulier',
            'file' => 'Plisséhor.html',
            'description' => 'Pleated insect screen order form with dimensions, quality, type, opening direction, profile, and threshold options.',
        ],
        'pvc' => [
            'name' => 'PVC Fiyat Teklifi Talebi',
            'file' => 'PVC.html',
            'description' => 'PVC price quote request form with position, dimensions, series, color, glass layer, and glass type.',
        ],
        'zip-perde' => [
            'name' => 'Zip-perde Fiyat Teklifi Talebi',
            'file' => 'Zip-perde.html',
            'description' => 'Zip screen price quote request form with curtain type, dimensions, aluminum color, fabric, and motor options.',
        ],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    public function scopeSubmitted(Builder $query): Builder
    {
        return $query->where('status', 'submitted');
    }

    /**
     * Available form types, sourced from the admin-editable
     * form_definitions table when seeded, falling back to the
     * legacy hard-coded list.
     */
    public static function pdfTypes(): array
    {
        $definitions = FormDefinition::orderBy('sort_order')->get();

        if ($definitions->isEmpty()) {
            return static::$legacyTypes;
        }

        return $definitions->mapWithKeys(fn (FormDefinition $definition) => [
            $definition->slug => [
                'id' => $definition->id,
                'name' => $definition->name,
                'file' => $definition->file ?? $definition->slug . '.html',
                'description' => $definition->description ?? '',
                'is_active' => $definition->is_active,
            ],
        ])->toArray();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('submission_photos');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(200)
            ->height(200)
            ->sharpen(10);
    }
}
