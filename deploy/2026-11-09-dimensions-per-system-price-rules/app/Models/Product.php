<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, \App\Traits\HasTranslations;

    protected array $translatable = ['name', 'short_description', 'description', 'technical_specs', 'options', 'faqs', 'success_stories', 'features'];

    protected $guarded = ['id'];

    protected $fillable = [
        'category_id', 'form_definition_id', 'name', 'slug', 'short_description', 'description',
        'technical_specs', 'options', 'faqs', 'success_stories', 'features',
        'base_price', 'warranty_years',
        'is_active', 'show_quote_prices', 'dimensions', 'sort_order'
    ];

    protected function casts(): array
    {
        return [
            'technical_specs' => 'array',
            'options' => 'array',
            'faqs' => 'array',
            'success_stories' => 'array',
            'features' => 'array',
            'base_price' => 'decimal:2',
            'is_active' => 'boolean',
            'show_quote_prices' => 'boolean',
            'dimensions' => 'array',
            'product_images' => 'array',
            'product_thumbnails' => 'array',
        ];
    }

    public function category() { return $this->belongsTo(ProductCategory::class, 'category_id'); }
    public function formDefinition() { return $this->belongsTo(FormDefinition::class); }
    public function quoteItems() { return $this->hasMany(QuoteItem::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function reviews() { return $this->hasMany(ProductReview::class); }
    /** Quote products of this system's quote page (the general ones are shown too). */
    public function quoteProducts() { return $this->belongsToMany(ConfiguratorGroup::class, 'configurator_group_product'); }
    /** Price list of this system (veranda by width × depth). */
    public function priceTiers() { return $this->hasMany(ConfiguratorPricing::class)->whereNull('group_id'); }

    /** Feature blocks under the product title ("Made to measure", "Warranty", ...); empty = the standard ones. */
    public function localizedFeatures(?string $locale = null): array
    {
        return $this->localizedList('features', 'title', $locale) ?: $this->standardFeatures($locale);
    }

    /** The blocks shown when none are set for the product (warranty only with warranty years). */
    public function standardFeatures(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $t = fn (string $key, array $replace = []) => __($key, $replace, $locale);
        $years = $this->warranty_years ? trans_choice('frontend.product_page.years', (int) $this->warranty_years, ['count' => $this->warranty_years], $locale) : null;

        return array_values(array_filter([
            ['icon' => 'fa-solid fa-ruler-combined', 'title' => $t('frontend.product_page.made_to_measure'), 'text' => $t('frontend.product_page.made_to_measure_text')],
            ['icon' => 'fa-solid fa-award', 'title' => $t('frontend.products.quality_badge'), 'text' => $t('frontend.products.quality_text')],
            ['icon' => 'fa-solid fa-screwdriver-wrench', 'title' => $t('frontend.product_page.installation'), 'text' => $t('frontend.product_page.installation_text')],
            $years ? ['icon' => 'fa-solid fa-shield-halved', 'title' => $t('frontend.products.warranty_badge'), 'text' => $t('frontend.product_page.warranty_text', ['years' => $years])] : null,
        ]));
    }

    public function localizedFaqs(?string $locale = null): array
    {
        return $this->localizedList('faqs', 'question', $locale);
    }

    public function localizedSuccessStories(?string $locale = null): array
    {
        return $this->localizedList('success_stories', 'title', $locale);
    }

    public function localizedTechnicalSpecs(?string $locale = null): array
    {
        $value = $this->localizedValue('technical_specs', $locale);

        return is_array($value) ? $value : [];
    }

    public function localizedOptions(?string $locale = null): array
    {
        $value = $this->localizedValue('options', $locale);

        return is_array($value) ? $value : [];
    }

    public function localizedValue(string $field, ?string $locale = null): mixed
    {
        $value = $this->getTranslation($field, $locale);

        return $value === null ? '' : $value;
    }

    private function localizedList(string $field, string $labelKey, ?string $locale = null): array
    {
        $value = $this->localizedValue($field, $locale);

        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter($value, fn ($item) => is_array($item) && filled($item[$labelKey] ?? null)));
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('product_images')->withResponsiveImages();
        $this->addMediaCollection('product_thumbnails')->singleFile();
        $this->addMediaCollection('technical_drawings');
        $this->addMediaCollection('product_brochures')->singleFile()
            ->acceptsMimeTypes(['application/pdf']);
    }
}
