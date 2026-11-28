<?php

namespace App\Filament\Resources\SystemTypeResource\Pages;

use App\Filament\Resources\SystemTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSystemTypes extends ListRecords
{
    protected static string $resource = SystemTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
