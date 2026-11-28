<?php

namespace App\Filament\Resources\ProductCategoryResource\Pages;

use App\Filament\Resources\ProductCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProductCategory extends EditRecord
{
    protected static string $resource = ProductCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        foreach (['name', 'description'] as $field) {
            $raw = $this->record->getRawOriginal($field);
            if (is_null($raw) || $raw === '') continue;
            $decoded = json_decode($raw, true);
            $data[$field] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                ? $decoded
                : ['en' => $raw];
        }
        return $data;
    }
}
