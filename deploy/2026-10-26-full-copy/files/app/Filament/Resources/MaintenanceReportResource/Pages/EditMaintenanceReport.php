<?php
namespace App\Filament\Resources\MaintenanceReportResource\Pages;
use App\Filament\Resources\MaintenanceReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMaintenanceReport extends EditRecord
{
    protected static string $resource = MaintenanceReportResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        foreach (['title', 'description', 'findings', 'actions_taken'] as $field) {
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
