<?php

namespace App\Filament\Resources\ProjectResource\RelationManagers;

use App\Support\ProjectLifecycle;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class ProjectStagesRelationManager extends RelationManager
{
    protected static string $relationship = 'stages';

    public function form(Form $form): Form
    {
        $locales = ['en', 'ar', 'nl', 'de', 'fr', 'tr'];
        $localeLabels = ['en' => admin_t('EN'), 'ar' => admin_t('AR'), 'nl' => admin_t('NL'), 'de' => admin_t('DE'), 'fr' => admin_t('FR'), 'tr' => admin_t('TR')];

        $labelTabs = [];
        $descriptionTabs = [];
        foreach ($locales as $locale) {
            $labelTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\TextInput::make('label.' . $locale)
                        ->label(admin_t('Stage label') . ' (' . strtoupper($locale) . ')')
                        ->required($locale === 'en')
                        ->maxLength(255),
                ]);
            $descriptionTabs[] = Forms\Components\Tabs\Tab::make($localeLabels[$locale])
                ->schema([
                    Forms\Components\Textarea::make('description.' . $locale)
                        ->label(admin_t('Description') . ' (' . strtoupper($locale) . ')')
                        ->rows(2),
                ]);
        }

        return $form
            ->schema([
                Forms\Components\Tabs::make('label_translations')
                    ->tabs($labelTabs)
                    ->columnSpanFull(),
                Forms\Components\Tabs::make('description_translations')
                    ->tabs($descriptionTabs)
                    ->columnSpanFull(),
                Forms\Components\Select::make('assigned_to')
                    ->label(admin_t('Assigned to'))
                    ->relationship('assignedTo', 'name')
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => admin_t('Pending'),
                        'in_progress' => admin_t('In Progress'),
                        'completed' => admin_t('Completed'),
                        'skipped' => admin_t('Skipped'),
                    ]),
                Forms\Components\DateTimePicker::make('started_at')
                    ->label(admin_t('Started at')),
                Forms\Components\DateTimePicker::make('completed_at')
                    ->label(admin_t('Completed at')),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('label')
            ->reorderable('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('label')
                    ->description(fn ($record) => $record->description)
                    ->weight('semibold')
                    ->limit(40),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'in_progress' => 'warning',
                        'completed' => 'success',
                        'skipped' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('assignedTo.name')
                    ->label(admin_t('Assigned to'))
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('started_at')
                    ->label(admin_t('Started'))
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('completed_at')
                    ->label(admin_t('Completed'))
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->label(admin_t('Duration'))
                    ->state(fn ($record) => ProjectLifecycle::humanDuration($record->durationDays())),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => admin_t('Pending'),
                        'in_progress' => admin_t('In Progress'),
                        'completed' => admin_t('Completed'),
                        'skipped' => admin_t('Skipped'),
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label(admin_t('Add Work Stage')),
            ])
            ->actions([
                Tables\Actions\Action::make('startStage')
                    ->label(admin_t('Start'))
                    ->icon('heroicon-o-play')
                    ->color('primary')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'in_progress',
                            'started_at' => now(),
                        ]);
                        ProjectLifecycle::logActivity(
                            $this->getOwnerRecord(),
                            'stage_started',
                            'Stage started',
                            $record->label,
                        );
                        ProjectLifecycle::recalculate($this->getOwnerRecord());
                    }),
                Tables\Actions\Action::make('completeStage')
                    ->label(admin_t('Complete'))
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'in_progress')
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'completed',
                            'completed_at' => now(),
                        ]);
                        ProjectLifecycle::logActivity(
                            $this->getOwnerRecord(),
                            'stage_completed',
                            'Stage completed',
                            $record->label,
                        );
                        ProjectLifecycle::recalculate($this->getOwnerRecord());
                    }),
                Tables\Actions\Action::make('skipStage')
                    ->label(admin_t('Skip'))
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn ($record) => in_array($record->status, ['pending', 'in_progress'], true))
                    ->action(function ($record) {
                        $record->update(['status' => 'skipped']);
                        ProjectLifecycle::logActivity(
                            $this->getOwnerRecord(),
                            'stage_skipped',
                            'Stage skipped',
                            $record->label,
                        );
                        ProjectLifecycle::recalculate($this->getOwnerRecord());
                    }),
                Tables\Actions\Action::make('resetStage')
                    ->label(admin_t('Reset'))
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('gray')
                    ->visible(fn ($record) => in_array($record->status, ['in_progress', 'completed', 'skipped'], true))
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'pending',
                            'started_at' => null,
                            'completed_at' => null,
                        ]);
                        ProjectLifecycle::logActivity(
                            $this->getOwnerRecord(),
                            'stage_reset',
                            'Stage reset',
                            $record->label,
                        );
                        ProjectLifecycle::recalculate($this->getOwnerRecord());
                    }),
                Tables\Actions\EditAction::make()
                    ->mutateRecordDataUsing(function (array $data, $record): array {
                        foreach (['label', 'description'] as $field) {
                            $raw = $record->getRawOriginal($field);
                            if (is_null($raw) || $raw === '') {
                                continue;
                            }
                            $decoded = json_decode($raw, true);
                            $data[$field] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                                ? $decoded
                                : ['en' => $raw];
                        }
                        return $data;
                    }),
            ]);
    }
}
