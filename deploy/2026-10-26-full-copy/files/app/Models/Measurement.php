<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Measurement extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\HasTranslations;

    protected array $translatable = ['notes'];

    protected $guarded = ['id'];

    protected function casts(): array { return ['data' => 'json']; }

    public function customer() { return $this->belongsTo(Customer::class); }
    public function appointment() { return $this->belongsTo(Appointment::class); }
    public function quote() { return $this->belongsTo(Quote::class); }
    public function measuredBy() { return $this->belongsTo(User::class, 'measured_by'); }
}
