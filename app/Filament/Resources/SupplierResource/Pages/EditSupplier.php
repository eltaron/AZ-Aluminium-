<?php
namespace App\Filament\Resources\SupplierResource\Pages;
use App\Filament\Resources\SupplierResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSupplier extends EditRecord
{
    protected static string $resource = SupplierResource::class;
    protected function getHeaderActions(): array { return [SupplierResource::portalAccountAction(Actions\Action::class), Actions\DeleteAction::make()]; }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        foreach (['notes', 'payment_terms'] as $field) {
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
