<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceReport extends Model
{
    use HasFactory, SoftDeletes;
    use \App\Traits\HasTranslations;

    protected $guarded = ['id'];
    protected array $translatable = ['title', 'description', 'findings', 'actions_taken'];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'completed_at' => 'datetime',
            'parts_used' => 'array',
            'costs' => 'decimal:2',
        ];
    }

    public function ticket() { return $this->belongsTo(Ticket::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
    public function order() { return $this->belongsTo(Order::class); }
}
