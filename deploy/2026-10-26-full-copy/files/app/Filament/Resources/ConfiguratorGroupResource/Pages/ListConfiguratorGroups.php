<?php

namespace App\Filament\Resources\ConfiguratorGroupResource\Pages;

use App\Filament\Resources\ConfiguratorGroupResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListConfiguratorGroups extends ListRecords
{
    protected static string $resource = ConfiguratorGroupResource::class;

    /** Star on a card. */
    public function toggleFavorite(int $id): void
    {
        $group = \App\Models\ConfiguratorGroup::findOrFail($id);
        $group->update(['is_favorite' => ! $group->is_favorite]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
