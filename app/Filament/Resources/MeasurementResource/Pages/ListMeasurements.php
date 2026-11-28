<?php

namespace App\Filament\Resources\MeasurementResource\Pages;

use App\Filament\Resources\MeasurementResource;
use App\Filament\Widgets\MeasurementStatsOverview;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMeasurements extends ListRecords
{
    protected static string $resource = MeasurementResource::class;

    protected function getHeaderActions(): array { return [Actions\CreateAction::make()]; }

    protected function getHeaderWidgets(): array { return [MeasurementStatsOverview::class]; }
}
