<?php

namespace App\Filament\Resources\CustomerResource\Pages;

use App\Filament\Resources\CustomerResource;
use App\Filament\Widgets\CustomerStatsOverview;
use App\Filament\Widgets\CustomersPerMonthChart;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCustomers extends ListRecords
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('board')
                ->label(__('admin.resources.customers.board'))
                ->icon('heroicon-o-squares-2x2')
                ->color('primary')
                ->url(CustomerResource::getUrl('board')),
            Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            CustomerStatsOverview::class,
            CustomersPerMonthChart::class,
        ];
    }
}
