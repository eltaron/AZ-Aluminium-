<?php
namespace App\Filament\Resources\MeasurementResource\Pages;
use App\Filament\Resources\MeasurementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMeasurement extends EditRecord
{
    protected static string $resource = MeasurementResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $raw = $this->record->getRawOriginal('notes');
        if (!is_null($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            $data['notes'] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                ? $decoded
                : ['en' => $raw];
        }
        return $data;
    }
}
