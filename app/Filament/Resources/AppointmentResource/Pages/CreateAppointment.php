<?php

namespace App\Filament\Resources\AppointmentResource\Pages;

use App\Filament\Resources\AppointmentResource;
use App\Notifications\NewAppointmentNotification;
use Filament\Resources\Pages\CreateRecord;

class CreateAppointment extends CreateRecord
{
    protected static string $resource = AppointmentResource::class;

    public function mount(): void
    {
        parent::mount();

        $customerId = (int) request()->query('customer_id');

        if ($customerId > 0) {
            $this->form->fill(['customer_id' => $customerId]);
        }
    }

    protected function afterCreate(): void
    {
        $customer = $this->record->customer;

        if ($customer && $customer->email) {
            $customer->notify(new NewAppointmentNotification($this->record));
        }
    }
}
