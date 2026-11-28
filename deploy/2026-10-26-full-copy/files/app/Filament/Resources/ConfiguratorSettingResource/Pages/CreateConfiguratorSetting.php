<?php

namespace App\Filament\Resources\ConfiguratorSettingResource\Pages;

use App\Filament\Resources\ConfiguratorSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateConfiguratorSetting extends CreateRecord
{
    protected static string $resource = ConfiguratorSettingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return ConfiguratorSettingResource::mapImageValueForSave($data);
    }
}
