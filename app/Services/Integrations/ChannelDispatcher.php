<?php

namespace App\Services\Integrations;

use App\Models\Conversation;
use App\Models\Message;

class ChannelDispatcher
{
    public function __construct(
        private readonly WhatsAppService $whatsapp,
        private readonly FacebookService $facebook,
        private readonly EmailService $email,
    ) {
    }

    public function send(Conversation $conversation, string $body, ?int $createdBy = null): array
    {
        $body = trim($body);
        if ($body === '') {
            return ['success' => false, 'message' => 'empty'];
        }

        return match ($conversation->channel) {
            'whatsapp' => $this->sendWhatsApp($conversation, $body, $createdBy),
            'facebook' => $this->sendFacebook($conversation, $body, $createdBy),
            'email' => $this->sendEmail($conversation, $body, $createdBy),
            'web' => $this->storeLocal($conversation, $body, $createdBy),
            default => ['success' => false, 'message' => 'unsupported'],
        };
    }

    private function sendWhatsApp(Conversation $conversation, string $body, ?int $createdBy): array
    {
        if (! config('services.whatsapp.business_phone_number_id') || ! config('services.whatsapp.api_token')) {
            return $this->failed($conversation, $body, $createdBy, 'whatsapp_not_configured');
        }

        return $this->whatsapp->sendTextMessage($conversation->contact_identifier, $body, $createdBy)
            ? ['success' => true, 'message' => 'sent']
            : $this->failed($conversation, $body, $createdBy, 'whatsapp_send_failed');
    }

    private function sendFacebook(Conversation $conversation, string $body, ?int $createdBy): array
    {
        if (! config('services.facebook.page_id') || ! config('services.facebook.access_token')) {
            return $this->failed($conversation, $body, $createdBy, 'facebook_not_configured');
        }

        return $this->facebook->sendMessage($conversation->contact_identifier, $body, $createdBy)
            ? ['success' => true, 'message' => 'sent']
            : $this->failed($conversation, $body, $createdBy, 'facebook_send_failed');
    }

    private function sendEmail(Conversation $conversation, string $body, ?int $createdBy): array
    {
        $subject = 'Re: ' . $conversation->contact_name . ' - AZ Aluminium';

        return $this->email->sendEmail($conversation->contact_identifier, $subject, $body, null, $createdBy)
            ? ['success' => true, 'message' => 'sent']
            : $this->failed($conversation, $body, $createdBy, 'email_send_failed');
    }

    private function storeLocal(Conversation $conversation, string $body, ?int $createdBy): array
    {
        Message::create([
            'conversation_id' => $conversation->id,
            'channel' => 'web',
            'direction' => 'outbound',
            'status' => 'sent',
            'body' => $body,
            'from' => 'system',
            'created_by' => $createdBy,
        ]);

        return ['success' => true, 'message' => 'sent'];
    }

    private function failed(Conversation $conversation, string $body, ?int $createdBy, string $message): array
    {
        Message::create([
            'conversation_id' => $conversation->id,
            'channel' => $conversation->channel,
            'direction' => 'outbound',
            'status' => 'failed',
            'body' => $body,
            'from' => 'system',
            'created_by' => $createdBy,
        ]);

        return ['success' => false, 'message' => $message];
    }
}
