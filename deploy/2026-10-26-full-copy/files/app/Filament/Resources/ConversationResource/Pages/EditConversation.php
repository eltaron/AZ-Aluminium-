<?php

namespace App\Filament\Resources\ConversationResource\Pages;

use App\Filament\Resources\ConversationResource;
use App\Services\Integrations\ChannelDispatcher;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditConversation extends EditRecord
{
    protected static string $resource = ConversationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('reply')
                ->label(__('admin.conversations.reply'))
                ->icon('heroicon-o-paper-airplane')
                ->color('primary')
                ->form([
                    Forms\Components\Textarea::make('message')
                        ->label(__('admin.conversations.message'))
                        ->required()
                        ->rows(5)
                        ->placeholder(__('admin.conversations.reply_placeholder')),
                ])
                ->modalSubmitActionLabel(__('admin.conversations.send'))
                ->action(function (array $data, EditConversation $livewire): void {
                    $result = app(ChannelDispatcher::class)->send(
                        $livewire->record,
                        $data['message'],
                        auth()->id()
                    );

                    $key = $result['success'] ? 'reply_sent' : ($result['message'] ?? 'reply_failed');

                    Notification::make()
                        ->title(__('admin.conversations.' . $key))
                        ->success($result['success'])
                        ->danger(! $result['success'])
                        ->send();
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
