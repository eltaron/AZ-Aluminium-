<?php

namespace App\Filament\Resources\TechnicianResource\Pages;

use App\Filament\Resources\TechnicianResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTechnician extends EditRecord
{
    protected static string $resource = TechnicianResource::class;

    protected function getHeaderActions(): array
    {
        return [TechnicianResource::loginLinkAction(Actions\Action::class)];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // the name is stored per language: edit it in the current one
        $data['name'] = $this->record->name;

        return $data;
    }
}
