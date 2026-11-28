<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Resources\ProjectResource\RelationManagers\GalleryItemsRelationManager;
use App\Filament\Resources\ProjectResource\RelationManagers\ProjectMilestonesRelationManager;
use App\Filament\Resources\ProjectResource\RelationManagers\ProjectStagesRelationManager;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    public static function getNavigationGroup(): ?string
    {
        return admin_t('Projects');
    }
    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return __('admin.resources.projects.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.projects.plural');
    }

    public static function getModel(): string
    {
        return Project::class;
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-wrench-screwdriver';
    }

    public static function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $nameTabs = [];
        $detailTabs = [];
        $caseStudyTabs = [];
        foreach ($locales as $locale) {
            $nameTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\TextInput::make('name.' . $locale)
                        ->label(admin_t('Name') . ' (' . strtoupper($locale) . ')')
                        ->required(fn (\Filament\Forms\Get $get) => $locale === 'en' && collect($locales)->every(fn ($l) => blank($get('name.' . $l)))),
                ]);
            $detailTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\RichEditor::make('description.' . $locale)
                        ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')'),
                    Forms\Components\Textarea::make('notes.' . $locale)
                        ->label(admin_t('Notes') . ' (' . strtoupper($locale) . ')'),
                ]);
            $caseStudyTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\RichEditor::make('challenge.' . $locale)
                        ->label(admin_t('Challenge') . ' (' . strtoupper($locale) . ')')
                        ->placeholder(admin_t('The problem or requirement the client had...')),
                    Forms\Components\RichEditor::make('solution.' . $locale)
                        ->label(admin_t('Solution') . ' (' . strtoupper($locale) . ')')
                        ->placeholder(admin_t('How AZ Aluminium solved it...')),
                    Forms\Components\RichEditor::make('result.' . $locale)
                        ->label(admin_t('Result') . ' (' . strtoupper($locale) . ')')
                        ->placeholder(admin_t('Outcome, numbers, client feedback...')),
                ]);
        }

        return $form
            ->schema([
                Tabs::make('Project')
                    ->tabs([
                        Tab::make(admin_t('General'))
                            ->schema([
                                Forms\Components\Select::make('customer_id')
                                    ->relationship('customer', 'company_name')
                                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->company_name ?: ($record->contact_name ?: ($record->email ?: '#' . $record->id)))
                                    ->searchable(['company_name', 'contact_name', 'email'])
                                    ->preload()
                                    ->required(),
                                Forms\Components\Tabs::make('name_translations')
                                    ->tabs($nameTabs),
                                Forms\Components\Select::make('status')
                                    ->options(static::statusOptions())
                                    ->default('planned')
                                    ->required(),
                                Forms\Components\TextInput::make('progress')
                                    ->numeric()
                                    ->suffix('%')
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->default(0)
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? $state : 0),
                                Forms\Components\Select::make('priority')
                                    ->options([
                                        'low' => admin_t('Low'),
                                        'medium' => admin_t('Medium'),
                                        'high' => admin_t('High'),
                                        'urgent' => admin_t('Urgent'),
                                    ])
                                    ->default('medium')
                                    ->required(),
                                Forms\Components\TextInput::make('location')
                                    ->maxLength(255),
                                Forms\Components\Toggle::make('show_on_homepage')
                                    ->label(admin_t('Show on public homepage'))
                                    ->helperText(admin_t('Display this project on the public website (home + projects page).'))
                                    ->default(false),
                            ]),
                        Tab::make(admin_t('Details'))
                            ->schema([
                                Forms\Components\Select::make('order_id')
                                    ->relationship('order', 'order_number')
                                    ->nullable(),
                                Forms\Components\Select::make('quote_id')
                                    ->relationship('quote', 'quote_number')
                                    ->nullable(),
                                Forms\Components\Tabs::make('detail_translations')
                                    ->tabs($detailTabs),
                                Forms\Components\DatePicker::make('start_date'),
                                Forms\Components\DatePicker::make('end_date'),
                                Forms\Components\Select::make('assigned_to')
                                    ->relationship('assignedTo', 'name'),
                            ]),
                        Tab::make(admin_t('Technical Specs'))
                            ->schema([
                                \App\Filament\Support\Translatable::tabs('specs_translations', fn (string $locale) => [
                                    Forms\Components\KeyValue::make('technical_specs.' . $locale)
                                        ->label(admin_t('Technical Specifications') . ' (' . strtoupper($locale) . ')')
                                        ->reorderable()
                                        ->keyLabel('Attribute')
                                        ->valueLabel('Value'),
                                    Forms\Components\Repeater::make('features.' . $locale)
                                        ->label(admin_t('Features / Highlights') . ' (' . strtoupper($locale) . ')')
                                        ->schema([
                                            Forms\Components\TextInput::make('text')
                                                ->label(admin_t('Highlight'))
                                                ->required()
                                                ->maxLength(255),
                                        ])
                                        ->default([])
                                        ->collapsible(),
                                ]),
                            ]),
                        Tab::make(admin_t('Case Study'))
                            ->schema([
                                Forms\Components\Tabs::make('case_study_translations')
                                    ->tabs($caseStudyTabs),
                            ]),
                        Tab::make(admin_t('Photos'))
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('project_photos')
                                    ->label(admin_t('Project Photos'))
                                    ->helperText(admin_t('The first photo is used as the cover image on the public website.'))
                                    ->collection('project_photos')
                                    ->multiple()
                                    ->reorderable()
                                    ->image()
                                    ->imageEditor()
                                    ->maxSize(8192)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->panelLayout('grid'),
                            ]),
                        Tab::make(admin_t('Documents'))
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('project_documents')
                                    ->label(admin_t('Project Documents'))
                                    ->collection('project_documents')
                                    ->multiple()
                                    ->directory('projects/documents')
                                    ->visibility('public'),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    /** Every status used across the app (quotes, technician and customer portals). */
    public static function statusOptions(): array
    {
        return [
            'planned' => admin_t('Planned'),
            'pending' => admin_t('Pending'),
            'scheduled' => admin_t('Scheduled'),
            'in_progress' => admin_t('In progress'),
            'on_hold' => admin_t('On hold'),
            'active' => admin_t('Active'),
            'completed' => admin_t('Completed'),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label(admin_t('Image'))
                    ->width(64)
                    ->height(48)
                    ->square(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('customer.company_name')
                    ->label(__('admin.labels.customer')),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => static::statusOptions()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'active', 'in_progress' => 'info',
                        'completed' => 'success',
                        'on_hold' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('progress')
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('priority')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'low' => 'gray',
                        'medium' => 'info',
                        'high' => 'warning',
'urgent' => 'danger',
                           default => 'gray',
                       }),
                Tables\Columns\TextColumn::make('location'),
                Tables\Columns\ToggleColumn::make('show_on_homepage')
                    ->label(admin_t('Public')),
                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('assignedTo.name')
                    ->label(__('admin.labels.assigned_to')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(static::statusOptions()),
                Tables\Filters\SelectFilter::make('priority')
                    ->options([
                        'low' => admin_t('Low'),
                        'medium' => admin_t('Medium'),
                        'high' => admin_t('High'),
                        'urgent' => admin_t('Urgent'),
                    ]),
                Tables\Filters\SelectFilter::make('customer_id')
                    ->relationship('customer', 'company_name'),
                Tables\Filters\TernaryFilter::make('show_on_homepage')
                    ->label(admin_t('Public homepage'))
                    ->placeholder(admin_t('All projects'))
                    ->trueLabel(admin_t('Shown on homepage'))
                    ->falseLabel(admin_t('Hidden from homepage')),
                Tables\Filters\Filter::make('start_date')
                    ->form([
                        Forms\Components\DatePicker::make('from'),
                        Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'], fn ($q) => $q->whereDate('start_date', '>=', $data['from']))
                        ->when($data['until'], fn ($q) => $q->whereDate('start_date', '<=', $data['until']))),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ProjectStagesRelationManager::class,
            ProjectMilestonesRelationManager::class,
            GalleryItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
            'tracking' => Pages\TrackingReport::route('/{record}/tracking'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(static::getModel(), static::class, function () {
            $count = static::getModel()::where('status', 'active')->count();
            return $count ?: null;
        });
    }
}
