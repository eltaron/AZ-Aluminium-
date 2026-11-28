<?php

namespace App\Filament\Resources\InvoiceResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    public static function getTitle(\Illuminate\Database\Eloquent\Model $ownerRecord, string $pageClass): string
    {
        return admin_t('Payments');
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('amount')
                ->required()
                ->numeric()
                ->prefix('€')
                ->minValue(0.01),
            Forms\Components\Select::make('method')
                ->options([
                    'cash' => admin_t('Cash'),
                    'online' => admin_t('Online'),
                    'bank_transfer' => admin_t('Bank Transfer'),
                    'card' => admin_t('Card'),
                    'other' => admin_t('Other'),
                ])
                ->default('cash')
                ->required(),
            Forms\Components\DateTimePicker::make('paid_at')
                ->default(now()),
            Forms\Components\TextInput::make('reference'),
            Forms\Components\Textarea::make('notes'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('reference')
            ->columns([
                Tables\Columns\TextColumn::make('amount')->money('EUR')->sortable(),
                Tables\Columns\TextColumn::make('method')->badge(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
'paid' => 'success', 'pending' => 'warning', 'failed' => 'danger', 'refunded' => 'gray', default => 'gray',
               }),
                Tables\Columns\TextColumn::make('reference')->searchable(),
                Tables\Columns\TextColumn::make('paid_at')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('createdBy.name')->label(admin_t('Recorded by')),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([
                Tables\Actions\Action::make('recordManualPayment')
                    ->label(admin_t('Record Manual Payment'))
                    ->icon('heroicon-o-banknotes')
                    ->form(fn (Form $form) => $form->schema([
                        Forms\Components\TextInput::make('amount')
                            ->required()
                            ->numeric()
                            ->prefix('€')
                            ->minValue(0.01),
                        Forms\Components\Select::make('method')
                            ->options([
                                'cash' => admin_t('Cash'),
                                'online' => admin_t('Online'),
                                'bank_transfer' => admin_t('Bank Transfer'),
                                'card' => admin_t('Card'),
                                'other' => admin_t('Other'),
                            ])
                            ->default('cash')
                            ->required(),
                        Forms\Components\DateTimePicker::make('paid_at')
                            ->default(now()),
                        Forms\Components\TextInput::make('reference'),
                        Forms\Components\Textarea::make('notes'),
                    ]))
                    ->action(function (array $data, Table $table) {
                        $invoice = $this->getOwnerRecord();

                        app(\App\Services\InvoiceService::class)->recordPayment(
                            $invoice,
                            (float) $data['amount'],
                            $data['method'] ?? 'cash',
                            $data['reference'] ?? null,
                            $data['paid_at'] ?? now(),
                            $data['notes'] ?? null,
                            \Filament\Facades\Filament::auth()->user(),
                        );

                        Notification::make()
                            ->title(admin_t('Payment recorded'))
                            ->body("Invoice {$invoice->invoice_number} is now {$invoice->fresh()->status}.")
                            ->success()
                            ->send();

                        $table->getLivewire()->call('$refresh');
                    }),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}