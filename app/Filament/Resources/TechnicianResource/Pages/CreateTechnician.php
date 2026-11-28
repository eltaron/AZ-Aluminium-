<?php

namespace App\Filament\Resources\TechnicianResource\Pages;

use App\Filament\Resources\TechnicianResource;
use App\Support\PortalAccount;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateTechnician extends CreateRecord
{
    protected static string $resource = TechnicianResource::class;

    /** An existing user with this e-mail cannot occur (unique rule); without a password a set-password link is sent. */
    protected function handleRecordCreation(array $data): Model
    {
        [$user] = PortalAccount::ensure($data['email'], $data['name'], 'technician', $data['phone'] ?? null, $data['password'] ?? null);
        unset($data['password']);
        $user->update($data);

        return $user;
    }
}
