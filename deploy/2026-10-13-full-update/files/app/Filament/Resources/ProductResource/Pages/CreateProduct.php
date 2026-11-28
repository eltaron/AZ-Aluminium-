<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Support\TranslatablePayload;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        foreach ($this->translatableFields() as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            $data[$field] = $this->stripEmptyLocales($data[$field]);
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

    private function stripEmptyLocales(mixed $value): array
    {
        $normalized = TranslatablePayload::normalize($value);

        return array_filter(
            $normalized,
            fn ($payload) => is_array($payload) ? $payload !== [] : filled($payload)
        );
    }
}