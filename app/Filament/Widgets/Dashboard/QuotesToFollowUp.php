<?php

namespace App\Filament\Widgets\Dashboard;

use App\Filament\Resources\QuoteResource;
use App\Models\Quote;
use App\Support\EmailTemplates;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** Quotes that need an action: change requests, opened but not answered, expiring soon, drafts left behind. */
class QuotesToFollowUp extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 2];

    public function getTableHeading(): string
    {
        return admin_t('Quotes to follow up');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Quote::query()->with('customer')
                ->where(fn ($q) => $q->where('status', 'negotiating')
                    ->orWhere(fn ($q) => $q->whereIn('status', ['sent', 'viewed', 'active'])->whereNotNull('viewed_at'))
                    ->orWhere(fn ($q) => $q->whereIn('status', ['sent', 'viewed', 'active', 'pending'])->whereBetween('valid_until', [now(), now()->addDays(7)]))
                    ->orWhere(fn ($q) => $q->whereIn('status', ['draft', 'pending'])->where('created_at', '<', now()->subDays(3))))
                ->orderByRaw("FIELD(status, 'negotiating', 'viewed', 'active', 'sent', 'pending', 'draft')")
                ->latest('updated_at'))
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->recordUrl(fn (Quote $record) => QuoteResource::getUrl('edit', ['record' => $record]))
            ->columns([
                Tables\Columns\TextColumn::make('quote_number')->label(admin_t('Quote'))->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('customer_name')->label(admin_t('Customer'))
                    ->state(fn (Quote $record) => $record->customer?->contact_name ?: ($record->customer?->company_name ?: ($record->customer?->email ?? '—'))),
                Tables\Columns\TextColumn::make('status')->label(admin_t('Status'))->badge()
                    ->formatStateUsing(fn ($state) => EmailTemplates::status($state))
                    ->color(fn ($state) => match ($state) { 'negotiating' => 'warning', 'viewed', 'active' => 'info', 'draft', 'pending' => 'gray', default => 'primary' }),
                Tables\Columns\TextColumn::make('reason')->label(admin_t('Why'))
                    ->state(fn (Quote $record) => match (true) {
                        $record->status === 'negotiating' => admin_t('Customer asked for changes'),
                        $record->valid_until && $record->valid_until->between(now(), now()->addDays(7)) => admin_t('Expires') . ' ' . $record->valid_until->locale(app()->getLocale())->diffForHumans(),
                        in_array($record->status, ['draft', 'pending'], true) => admin_t('Not sent yet'),
                        default => admin_t('Opened, no answer yet'),
                    })->color('gray'),
                Tables\Columns\TextColumn::make('total')->label(admin_t('Total'))->money('EUR')->alignEnd(),
            ])
            ->emptyStateHeading(admin_t('Nothing to follow up'))
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}
