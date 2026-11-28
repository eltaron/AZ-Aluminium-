<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseTableWidget;

class RecentOrdersTable extends BaseTableWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()->latest()->limit(10)
            )
            ->columns([
                TextColumn::make('order_number')
                    ->label(admin_t('Order #'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer.full_name')
                    ->label(admin_t('Customer'))
                    ->searchable(),
                TextColumn::make('total')
                    ->label(admin_t('Total'))
                    ->formatStateUsing(fn ($state) => number_format($state, 2) . ' €'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'in_production' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label(admin_t('Date'))
                    ->dateTime('d/m/Y'),
            ]);
    }
}
