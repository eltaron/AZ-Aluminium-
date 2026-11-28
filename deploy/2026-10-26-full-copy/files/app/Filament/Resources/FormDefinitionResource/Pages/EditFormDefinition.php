<?php

namespace App\Filament\Resources\FormDefinitionResource\Pages;

use App\Filament\Pages\CreateFormField;
use App\Filament\Resources\FormDefinitionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFormDefinition extends EditRecord
{
    protected static string $resource = FormDefinitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('addField')
                ->label(__('admin.form_fields.add_wizard'))
                ->icon('heroicon-o-sparkles')
                ->color('success')
                ->url(fn (): string => CreateFormField::getUrl(['form_definition_id' => $this->record->id])),
            Actions\DeleteAction::make(),
            Actions\Action::make('preview')
                ->label(__('admin.form_definitions.preview'))
                ->icon('heroicon-o-eye')
                ->url(fn (): string => route('pdf-form.show', $this->record->slug))
                ->openUrlInNewTab(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Existing names were written in Dutch and descriptions in English.
        return \App\Filament\Support\Translatable::fill($data, $this->record, ['name' => 'nl', 'description' => 'en']);
    }
}
