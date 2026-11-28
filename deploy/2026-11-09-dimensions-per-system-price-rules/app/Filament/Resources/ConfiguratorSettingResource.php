<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConfiguratorSettingResource\Pages;
use App\Models\ConfiguratorSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConfiguratorSettingResource extends Resource
{
    protected static ?string $model = ConfiguratorSetting::class;
    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Products');
    }
    protected static ?int $navigationSort = 7;
    public static function getModelLabel(): string
    {
        return admin_t('Configurator Setting');
    }
    public static function getPluralModelLabel(): string
    {
        return admin_t('Configurator Settings');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make(admin_t('Setting'))->schema([
                Forms\Components\TextInput::make('key')
                    ->label(admin_t('Setting Key'))
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->live()
                    ->helperText(admin_t('e.g. enabled_dimensions (width,depth,height), min_width, max_height, height_step, default_depth, vat_rate, base_image')),
                Forms\Components\Textarea::make('value')
                    ->label(admin_t('Value'))
                    ->required()
                    ->rows(3)
                    ->helperText(admin_t('String value stored for this key'))
                    ->visible(fn (Forms\Get $get): bool => $get('key') !== 'base_image'),
                // Separate state path: sharing "value" with the FileUpload corrupted text values.
                // Mapped to/from "value" by the Create/Edit pages (see mapImageValue*).
                Forms\Components\FileUpload::make('value_image')
                    ->label(admin_t('Base Image'))
                    ->disk('public')
                    ->directory('configurator')
                    ->image()
                    ->maxSize(2048)
                    ->required()
                    ->helperText(admin_t('Upload the base veranda preview image; the path is stored automatically.'))
                    ->visible(fn (Forms\Get $get): bool => $get('key') === 'base_image'),
            ]),
        ]);
    }

    public static function mapImageValueForFill(array $data): array
    {
        if (($data['key'] ?? null) === 'base_image') {
            $data['value_image'] = $data['value'] ?? null;
        }

        return $data;
    }

    public static function mapImageValueForSave(array $data): array
    {
        if (($data['key'] ?? null) === 'base_image') {
            $image = $data['value_image'] ?? null;
            $data['value'] = is_array($image) ? (array_values($image)[0] ?? null) : $image;
        }
        unset($data['value_image']);

        return $data;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('value')
                    ->limit(80)
                    ->wrap(),
            ])
            ->defaultSort('key')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConfiguratorSettings::route('/'),
            'create' => Pages\CreateConfiguratorSetting::route('/create'),
            'edit' => Pages\EditConfiguratorSetting::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            return static::getModel()::count();
        });
    }
}
