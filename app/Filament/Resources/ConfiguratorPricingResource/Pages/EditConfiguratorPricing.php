<?php

namespace App\Filament\Resources\ConfiguratorPricingResource\Pages;

use App\Filament\Resources\ConfiguratorPricingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditConfiguratorPricing extends EditRecord
{
    protected static string $resource = ConfiguratorPricingResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return ConfiguratorPricingResource::normalizeData($data);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
