<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FormDefinition extends Model
{
    use \App\Traits\HasTranslations;

    protected array $translatable = ['name', 'description'];

    protected $fillable = [
        'slug',
        'name',
        'file',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function fields(): HasMany
    {
        return $this->hasMany(FormField::class)->orderBy('sort_order');
    }

    /**
     * Build the nested field tree (top-level fields each carrying their children).
     */
    public function fieldsTree()
    {
        $grouped = $this->fields()->get()->groupBy('parent_id');

        $build = function ($parentId) use (&$build, $grouped) {
            $children = collect();
            foreach ($grouped->get($parentId, collect()) as $field) {
                $field->setRelation('children', $build($field->id));
                $children->push($field);
            }
            return $children;
        };

        return $build(null);
    }
}
