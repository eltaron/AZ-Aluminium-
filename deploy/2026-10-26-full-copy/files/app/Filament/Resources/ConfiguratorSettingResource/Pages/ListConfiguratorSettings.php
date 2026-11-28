<?php

namespace App\Filament\Resources\ConfiguratorSettingResource\Pages;

use App\Filament\Resources\ConfiguratorSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListConfiguratorSettings extends ListRecords
{
    protected static string $resource = ConfiguratorSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
