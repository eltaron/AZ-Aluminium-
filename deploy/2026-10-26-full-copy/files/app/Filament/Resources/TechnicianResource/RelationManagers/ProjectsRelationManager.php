<?php

namespace App\Filament\Resources\TechnicianResource\RelationManagers;

use App\Filament\Resources\ProjectResource;
use App\Models\Project;
use App\Support\EmailTemplates;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ProjectsRelationManager extends RelationManager
{
    protected static string $relationship = 'assignedProjects';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return admin_t('Projects');
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('start_date', 'desc')
            ->recordUrl(fn (Project $record) => EmailTemplates::adminUrl(ProjectResource::class, $record))
            ->columns([
                Tables\Columns\TextColumn::make('name')->label(admin_t('Project'))->weight('bold')
                    ->description(fn (Project $record) => $record->customer?->contact_name),
                Tables\Columns\TextColumn::make('status')->label(admin_t('Status'))->badge()
                    ->formatStateUsing(fn ($state) => admin_t(ucfirst(str_replace('_', ' ', (string) $state)))),
                Tables\Columns\TextColumn::make('progress')->label(admin_t('Progress'))->suffix('%')->alignCenter(),
                Tables\Columns\TextColumn::make('start_date')->label(admin_t('Start'))->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('end_date')->label(admin_t('End'))->date('d/m/Y'),
            ])
            ->emptyStateHeading(admin_t('No projects'));
    }
}
