<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemTypeAddon extends Model
{
    use \App\Traits\HasTranslations;

    protected array $translatable = ['name', 'description'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function systemType()
    {
        return $this->belongsTo(SystemType::class);
    }
}
