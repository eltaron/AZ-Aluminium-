<?php

namespace App\Filament\Resources\ConfiguratorSettingResource\Pages;

use App\Filament\Resources\ConfiguratorSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditConfiguratorSetting extends EditRecord
{
    protected static string $resource = ConfiguratorSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return ConfiguratorSettingResource::mapImageValueForFill($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return ConfiguratorSettingResource::mapImageValueForSave($data);
    }
}
