<?php

namespace App\Services\Integrations;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FacebookService
{
    private ?string $pageId;
    private ?string $accessToken;

    public function __construct()
    {
        $this->pageId = config('services.facebook.page_id');
        $this->accessToken = config('services.facebook.access_token');
    }
    public function sendMessage(string $recipientId, string $message, ?int $createdBy = null): bool
    {
        if (!$this->pageId || !$this->accessToken) return false;

        try {
            $response = Http::post("https://graph.facebook.com/v18.0/{$this->pageId}/messages?access_token={$this->accessToken}", [
                'recipient' => ['id' => $recipientId],
                'message' => ['text' => $message],
                'messaging_type' => 'RESPONSE',
            ]);

            if ($response->successful()) {
                $this->storeOutboundMessage($recipientId, $message, 'facebook', $createdBy);
                return true;
            }
            Log::error('Facebook send failed', ['response' => $response->body()]);
            return false;
        } catch (\Exception $e) {
            Log::error('Facebook exception: ' . $e->getMessage());
            return false;
        }
    }

    public function handleWebhook(array $payload): ?Conversation
    {
        if (!isset($payload['entry'][0]['messaging'][0])) return null;

        $messaging = $payload['entry'][0]['messaging'][0];
        $senderId = $messaging['sender']['id'];
        $messageText = $messaging['message']['text'] ?? '(non-text message)';

        $conversation = Conversation::firstOrCreate(
            ['channel' => 'facebook', 'contact_identifier' => $senderId],
            ['status' => 'active', 'lifecycle_stage' => 'lead']
        );

        Message::create([
            'conversation_id' => $conversation->id,
            'channel' => 'facebook',
            'direction' => 'inbound',
            'body' => $messageText,
            'payload' => $messaging,
            'from' => $senderId,
        ]);

        return $conversation;
    }

    public function verifyWebhook(string $mode, string $token, string $challenge): ?string
    {
        $verifyToken = config('services.facebook.verify_token', 'azaluminium_fb_verify');
        if ($mode === 'subscribe' && $token === $verifyToken) {
            return $challenge;
        }
        return null;
    }

    private function storeOutboundMessage(string $recipientId, string $body, string $channel, ?int $createdBy = null): void
    {
        $conversation = Conversation::firstOrCreate(
            ['channel' => $channel, 'contact_identifier' => $recipientId],
            ['status' => 'active', 'lifecycle_stage' => 'lead']
        );

        Message::create([
            'conversation_id' => $conversation->id,
            'channel' => $channel,
            'direction' => 'outbound',
            'body' => $body,
            'from' => 'system',
            'created_by' => $createdBy,
        ]);
    }
}
