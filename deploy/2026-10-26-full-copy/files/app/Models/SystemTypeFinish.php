<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemTypeFinish extends Model
{
    use \App\Traits\HasTranslations;

    protected array $translatable = ['name'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'price_adjustment' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function systemType()
    {
        return $this->belongsTo(SystemType::class);
    }
}
