<?php

namespace App\Filament\Resources\CustomerResource\Pages;

use App\Filament\Resources\CustomerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCustomer extends EditRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CustomerResource::archiveAction(Actions\Action::class),
            CustomerResource::unarchiveAction(Actions\Action::class),
            Actions\DeleteAction::make()
                ->visible(fn () => ! $this->record->hasTransactions())
                ->before(function ($action) {
                    if ($this->record->hasTransactions(fresh: true)) {
                        \Filament\Notifications\Notification::make()->title((new \App\Exceptions\CustomerHasTransactionsException($this->record))->getMessage())->danger()->send();
                        $action->cancel();
                    }
                }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $raw = $this->record->getRawOriginal('notes');
        if (!is_null($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            $data['notes'] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                ? $decoded
                : ['en' => $raw];
        }
        return $data;
    }
}
