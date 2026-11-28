<?php

namespace App\Filament\Resources\ConfiguratorGroupResource\Pages;

use App\Filament\Resources\ConfiguratorGroupResource;
use App\Models\ChangeLog;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\View\View;

class EditConfiguratorGroup extends EditRecord
{
    protected static string $resource = ConfiguratorGroupResource::class;

    /** Text of the internal note typed in the chatter. */
    public string $chatterNote = '';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Existing texts were entered in Dutch before the fields became translatable.
        $data = \App\Filament\Support\Translatable::fill($data, $this->record, ['name' => 'nl', 'description' => 'nl']);
        // attribute names of older products were saved per language already; keep them as arrays
        foreach ($data['product_attributes'] ?? [] as $i => $attribute) {
            if (isset($attribute['name']) && ! is_array($attribute['name'])) {
                $data['product_attributes'][$i]['name'] = ['nl' => $attribute['name']];
            }
        }

        return $data;
    }

    /** Odoo-style chatter below the product: notes and the change history. */
    public function getFooter(): ?View
    {
        return view('filament.quote-products.chatter', [
            'logs' => $this->record->changeLogs()->with('user')->limit(50)->get(),
        ]);
    }

    public function postNote(): void
    {
        $note = trim($this->chatterNote);
        if ($note === '') {
            return;
        }
        ChangeLog::create([
            'loggable_type' => $this->record->getMorphClass(),
            'loggable_id' => $this->record->getKey(),
            'user_id' => auth()->id(),
            'type' => 'note',
            'body' => $note,
        ]);
        $this->chatterNote = '';
        Notification::make()->title(admin_t('Note logged'))->success()->send();
    }
}
