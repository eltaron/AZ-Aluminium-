<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Http;

class Appointment extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\HasTranslations;

    protected array $translatable = ['notes', 'internal_notes'];

    protected $guarded = ['id'];

    protected $fillable = [
        'customer_id', 'order_id', 'type', 'status',
        'scheduled_at', 'started_at', 'completed_at', 'location',
        'latitude', 'longitude',
        'notes', 'internal_notes', 'customer_message', 'assigned_to'
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($appointment) {
            if (!$appointment->status) {
                $appointment->status = 'scheduled';
            }
        });
        static::saving(function ($appointment) {
            if ($appointment->location && (!$appointment->latitude || !$appointment->longitude)) {
                try {
                    $response = Http::withHeaders(['Accept-Language' => 'en'])
                        ->get('https://nominatim.openstreetmap.org/search', [
                            'q' => $appointment->location,
                            'format' => 'json',
                            'limit' => 1,
                        ]);
                    $data = $response->json();
                    if (!empty($data[0])) {
                        $appointment->latitude = (float) $data[0]['lat'];
                        $appointment->longitude = (float) $data[0]['lon'];
                    }
                } catch (\Exception $e) {
                    // geocoding failed silently
                }
            }
        });
    }

    public function customer() { return $this->belongsTo(Customer::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function assignedTo() { return $this->belongsTo(User::class, 'assigned_to'); }
}
