<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Support\TranslatablePayload;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('quotePage')
                ->label(admin_t('Open quote page'))
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn () => route('product.quote', $this->record->slug))
                ->openUrlInNewTab(),
            Actions\Action::make('priceList')
                ->label(admin_t('Price list'))
                ->icon('heroicon-o-currency-euro')
                ->color('gray')
                ->url(fn () => \App\Filament\Resources\ConfiguratorPricingResource::getUrl('index', [
                    'tableFilters' => ['product_id' => ['value' => $this->record->id]],
                ])),
            Actions\Action::make('quoteProducts')
                ->label(admin_t('Quote products'))
                ->icon('heroicon-o-cube')
                ->color('gray')
                ->url(fn () => \App\Filament\Resources\ConfiguratorGroupResource::getUrl('index', [
                    'tableFilters' => ['product_id' => ['value' => $this->record->id]],
                ])),
            Actions\DeleteAction::make(),
        ];
    }

    /** Product details, quote products, price list and reviews as tabs of one page. */
    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }

    public function getContentTabLabel(): ?string
    {
        return admin_t('Product');
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        foreach ($this->translatableFields() as $field) {
            $raw = $this->record->getRawOriginal($field);

            if (is_null($raw) || $raw === '') {
                $data[$field] = [];

                continue;
            }

            $data[$field] = TranslatablePayload::normalize($raw);
        }

        // no feature blocks of its own yet: start from the standard ones, ready to edit
        if (empty(array_filter($data['features'] ?? []))) {
            $data['features'] = collect(TranslatablePayload::locales())
                ->mapWithKeys(fn ($locale) => [$locale => $this->record->standardFeatures($locale)])->all();
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        foreach ($this->translatableFields() as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            $data[$field] = array_filter(
                TranslatablePayload::normalize($data[$field]),
                fn ($payload) => is_array($payload) ? $payload !== [] : filled($payload)
            );
        }

        return $data;
    }

    private function translatableFields(): array
    {
        return [
            'name',
            'short_description',
            'description',
            'technical_specs',
            'options',
            'faqs',
            'success_stories',
            'features',
        ];
    }
}