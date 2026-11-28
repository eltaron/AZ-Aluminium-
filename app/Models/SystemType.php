<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemType extends Model
{
    use \App\Traits\HasTranslations;

    protected array $translatable = ['name', 'description'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'price_per_m2' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function finishes()
    {
        return $this->hasMany(SystemTypeFinish::class)->orderBy('sort_order');
    }

    public function addons()
    {
        return $this->hasMany(SystemTypeAddon::class)->orderBy('sort_order');
    }
}
