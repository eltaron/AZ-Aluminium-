<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PdfSubmissionResource\Pages;
use App\Models\PdfSubmission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PdfSubmissionResource extends Resource
{
    protected static ?string $model = PdfSubmission::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-check';
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Content');
    }
    protected static ?int $navigationSort = 8;

    public static function getModelLabel(): string
    {
        return __('admin.resources.pdf_submissions.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.pdf_submissions.plural');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\Select::make('customer_id')
                    ->relationship('customer', 'company_name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label(admin_t('Customer')),
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label(admin_t('Filled By')),
                Forms\Components\Select::make('pdf_type')
                    ->options(collect(PdfSubmission::pdfTypes())->mapWithKeys(fn ($v, $k) => [$k => $v['name']])->toArray())
                    ->label(admin_t('PDF Type'))
                    ->required(),
                Forms\Components\Select::make('language')
                    ->options([
                        'en' => admin_t('English'),
                        'ar' => 'Ø§Ù„Ø¹Ø±Ø¨ÙŠØ©',
                        'nl' => admin_t('Nederlands'),
                        'de' => admin_t('Deutsch'),
                        'fr' => admin_t('Français'),
                        'tr' => admin_t('Türkçe'),
                    ])
                    ->label(admin_t('Language'))
                    ->required()
                    ->default('en'),
                Forms\Components\Select::make('status')
                    ->options([
                        'draft' => admin_t('Draft'),
                        'submitted' => admin_t('Submitted'),
                    ])
                    ->label(admin_t('Status'))
                    ->required()
                    ->default('submitted'),
                Forms\Components\KeyValue::make('form_data')
                    ->label(admin_t('Form Data')),
                Forms\Components\Select::make('project_id')
                    ->relationship('project', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => \App\Support\RecordLabel::make($record, 'name', ['company_name', 'email']))
                    ->searchable()
                    ->preload()
                    ->nullable(),
                Forms\Components\Select::make('order_id')
                    ->relationship('order', 'order_number')
                    ->searchable()
                    ->preload()
                    ->nullable(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer.company_name')
                    ->label(admin_t('Customer'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pdf_type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => PdfSubmission::pdfTypes()[$state]['name'] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'bestelformulier' => 'info',
                        'plisseegordijn' => 'success',
                        'plissehor' => 'warning',
                        'pvc' => 'danger',
'zip-perde' => 'gray',
                           default => 'gray',
                       }),
                Tables\Columns\TextColumn::make('language')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'en' => admin_t('English'),
                        'ar' => 'Ø§Ù„Ø¹Ø±Ø¨ÙŠØ©',
                        'nl' => admin_t('Nederlands'),
                        'de' => admin_t('Deutsch'),
                        'fr' => admin_t('Français'),
                        'tr' => admin_t('Türkçe'),
                        default => $state,
                    })
                    ->color('gray'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => $state === 'submitted' ? 'success' : 'warning')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label(admin_t('Filled By'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('project.name')
                    ->label(admin_t('Project'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('order.order_number')
                    ->label(admin_t('Order'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('pdf_type')
                    ->options(collect(PdfSubmission::pdfTypes())->mapWithKeys(fn ($v, $k) => [$k => $v['name']])->toArray())
                    ->label(admin_t('PDF Type')),
                Tables\Filters\SelectFilter::make('customer_id')
                    ->relationship('customer', 'company_name')
                    ->label(admin_t('Customer')),
                Tables\Filters\SelectFilter::make('language')
                    ->options([
                        'en' => admin_t('English'),
                        'ar' => 'Ø§Ù„Ø¹Ø±Ø¨ÙŠØ©',
                        'nl' => admin_t('Nederlands'),
                        'de' => admin_t('Deutsch'),
                        'fr' => admin_t('Français'),
                        'tr' => admin_t('Türkçe'),
                    ])
                    ->label(admin_t('Language')),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => admin_t('Draft'),
                        'submitted' => admin_t('Submitted'),
                    ])
                    ->label(admin_t('Status')),
            ])
            ->actions([
                Tables\Actions\Action::make('viewForm')
                    ->label(__('admin.pdf_types.view_form'))
                    ->icon('heroicon-o-document-text')
                    ->url(fn (PdfSubmission $record): string => route('pdf-form.view-submission', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('editSubmission')
                    ->label(__('admin.actions.edit'))
                    ->icon('heroicon-o-pencil')
                    ->form([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\Select::make('customer_id')
                                ->relationship('customer', 'company_name')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->label(admin_t('Customer')),
                            Forms\Components\Select::make('user_id')
                                ->relationship('user', 'name')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->label(admin_t('Filled By')),
                            Forms\Components\Select::make('pdf_type')
                                ->options(collect(PdfSubmission::pdfTypes())->mapWithKeys(fn ($v, $k) => [$k => $v['name']])->toArray())
                                ->label(admin_t('PDF Type'))
                                ->required(),
                             Forms\Components\Select::make('language')
                                ->options([
                                    'en' => admin_t('English'),
                                    'ar' => 'Ø§Ù„Ø¹Ø±Ø¨ÙŠØ©',
                                    'nl' => admin_t('Nederlands'),
                                    'de' => admin_t('Deutsch'),
                                    'fr' => admin_t('Français'),
                                    'tr' => admin_t('Türkçe'),
                                ])
                                ->label(admin_t('Language'))
                                ->required(),
                            Forms\Components\Select::make('status')
                                ->options([
                                    'draft' => admin_t('Draft'),
                                    'submitted' => admin_t('Submitted'),
                                ])
                                ->label(admin_t('Status'))
                                ->required(),
                            Forms\Components\Select::make('project_id')
                                ->relationship('project', 'name')
                                ->getOptionLabelFromRecordUsing(fn ($record) => \App\Support\RecordLabel::make($record, 'name', ['company_name', 'email']))
                                ->searchable()
                                ->preload()
                                ->nullable(),
                            Forms\Components\Select::make('order_id')
                                ->relationship('order', 'order_number')
                                ->searchable()
                                ->preload()
                                ->nullable(),
                        ]),
                    ])
                    ->modalHeading(__('admin.pdf_types.edit_submission'))
                    ->modalSubmitActionLabel(__('admin.actions.save'))
                    ->action(function (PdfSubmission $record, array $data): void {
                        $record->update($data);
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPdfSubmissions::route('/'),
            'create' => Pages\CreatePdfSubmission::route('/create'),
            'edit' => Pages\EditPdfSubmission::route('/{record}/edit'),
        ];
    }
}
