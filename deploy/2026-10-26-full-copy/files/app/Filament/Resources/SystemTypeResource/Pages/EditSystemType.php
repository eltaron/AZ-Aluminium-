<?php

namespace App\Filament\Resources\SystemTypeResource\Pages;

use App\Filament\Resources\SystemTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSystemType extends EditRecord
{
    protected static string $resource = SystemTypeResource::class;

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
