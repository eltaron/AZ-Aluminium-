<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Admin overrides for one email (see App\Support\EmailTemplates for the defaults). */
class EmailTemplate extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'subject' => 'array',
            'body' => 'array',
            'button' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /** Number of languages with at least one customised text. */
    public function customizedLocales(): array
    {
        return collect(['subject', 'body', 'button'])
            ->flatMap(fn (string $field) => array_keys(array_filter($this->{$field} ?? [], 'filled')))
            ->unique()
            ->values()
            ->all();
    }
}
