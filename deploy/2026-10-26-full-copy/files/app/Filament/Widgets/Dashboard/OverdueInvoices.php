<?php

namespace App\Filament\Widgets\Dashboard;

use App\Filament\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Support\EmailTemplates;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** Invoices still (partly) unpaid, the overdue ones first. */
class OverdueInvoices extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 7;

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 2];

    public function getTableHeading(): string
    {
        return admin_t('Invoices to collect');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Invoice::query()->with('customer')
                ->whereNotIn('status', ['paid', 'cancelled', 'draft'])
                ->orderByRaw('due_date IS NULL, due_date'))
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->recordUrl(fn (Invoice $record) => EmailTemplates::adminUrl(InvoiceResource::class, $record))
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')->label(admin_t('Invoice'))->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('customer_name')->label(admin_t('Customer'))
                    ->state(fn (Invoice $record) => $record->customer?->contact_name ?: ($record->customer?->company_name ?: ($record->customer?->email ?? '—'))),
                Tables\Columns\TextColumn::make('due_date')->label(admin_t('Due date'))
                    ->formatStateUsing(fn ($state) => $state?->locale(app()->getLocale())->translatedFormat('j M Y'))
                    ->description(fn (Invoice $record) => $record->due_date?->isPast() ? admin_t('Overdue') . ' · ' . $record->due_date->locale(app()->getLocale())->diffForHumans() : null)
                    ->color(fn (Invoice $record) => $record->due_date?->isPast() ? 'danger' : null),
                Tables\Columns\TextColumn::make('balance')->label(admin_t('To receive'))
                    ->state(fn (Invoice $record) => (float) $record->total - (float) $record->paid_amount)
                    ->money('EUR')->alignEnd()->weight('bold'),
            ])
            ->emptyStateHeading(admin_t('All invoices are paid'))
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}
