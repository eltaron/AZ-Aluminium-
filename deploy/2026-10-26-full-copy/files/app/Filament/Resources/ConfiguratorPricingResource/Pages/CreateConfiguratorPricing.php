<?php

namespace App\Filament\Resources\ConfiguratorPricingResource\Pages;

use App\Filament\Resources\ConfiguratorPricingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateConfiguratorPricing extends CreateRecord
{
    protected static string $resource = ConfiguratorPricingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return ConfiguratorPricingResource::normalizeData($data);
    }
}
