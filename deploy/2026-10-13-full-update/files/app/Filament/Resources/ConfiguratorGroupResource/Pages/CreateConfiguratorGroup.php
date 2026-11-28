<?php

namespace App\Filament\Resources\ConfiguratorGroupResource\Pages;

use App\Filament\Resources\ConfiguratorGroupResource;
use Filament\Resources\Pages\CreateRecord;

class CreateConfiguratorGroup extends CreateRecord
{
    protected static string $resource = ConfiguratorGroupResource::class;

    /** Opened from a product ("New quote product"): linked to that product. */
    protected function afterFill(): void
    {
        if ($productId = request()->integer('product_id')) {
            $this->data['product_id'] = $productId;
        }
    }
}
