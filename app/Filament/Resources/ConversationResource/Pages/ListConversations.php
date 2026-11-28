<?php

namespace App\Filament\Resources\ConversationResource\Pages;

use App\Filament\Resources\ConversationResource;
use App\Filament\Widgets\ConversationStatsOverview;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListConversations extends ListRecords
{
    protected static string $resource = ConversationResource::class;

    protected function getHeaderActions(): array { return []; }

    protected function getHeaderWidgets(): array { return [ConversationStatsOverview::class]; }
}
