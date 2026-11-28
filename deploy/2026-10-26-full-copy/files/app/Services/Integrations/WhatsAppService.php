<?php

namespace App\Services\Integrations;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private string $apiUrl;
    private string $token;
    private ?string $phoneNumberId;

    public function __construct()
    {
        $this->phoneNumberId = config('services.whatsapp.business_phone_number_id');
        $this->token = config('services.whatsapp.api_token');
        $this->apiUrl = config('services.whatsapp.api_url', 'https://graph.facebook.com/v18.0/');
    }

    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        $countryCode = (string) config('services.whatsapp.default_country_code', '20');

        if (str_starts_with($digits, '00')) {
            return $countryCode . substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            return $countryCode . substr($digits, 1);
        }

        return $digits;
    }

    public function sendTextMessage(string $to, string $message, ?int $createdBy = null): bool
    {
        if (!$this->phoneNumberId || !$this->token) {
            Log::warning('WhatsApp not configured');
            return false;
        }

        try {
            $response = Http::withToken($this->token)->post($this->apiUrl . $this->phoneNumberId . '/messages', [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'text',
                'text' => ['body' => $message],
            ]);

            if ($response->successful()) {
                $this->storeOutboundMessage($to, $message, 'whatsapp', $response->json(), $createdBy);
                return true;
            }

            Log::error('WhatsApp send failed', ['response' => $response->body()]);
            return false;
        } catch (\Exception $e) {
            Log::error('WhatsApp exception: ' . $e->getMessage());
            return false;
        }
    }

    public function sendTemplateMessage(string $to, string $templateName, array $params = []): bool
    {
        if (!$this->phoneNumberId || !$this->token) return false;

        try {
            $components = [['type' => 'body', 'parameters' => collect($params)->map(fn($v) => ['type' => 'text', 'text' => $v])->values()->toArray()]];

            $response = Http::withToken($this->token)->post($this->apiUrl . $this->phoneNumberId . '/messages', [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'template',
                'template' => ['name' => $templateName, 'language' => ['code' => 'en'], 'components' => $components],
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('WhatsApp template exception: ' . $e->getMessage());
            return false;
        }
    }

    public function sendDocument(string $to, string $documentUrl, string $caption = ''): bool
    {
        if (!$this->phoneNumberId || !$this->token) return false;

        try {
            $response = Http::withToken($this->token)->post($this->apiUrl . $this->phoneNumberId . '/messages', [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'document',
                'document' => ['link' => $documentUrl, 'caption' => $caption],
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('WhatsApp document exception: ' . $e->getMessage());
            return false;
        }
    }

    public function handleWebhook(array $payload): ?Conversation
    {
        if (!isset($payload['entry'][0]['changes'][0]['value']['messages'][0])) return null;

        $message = $payload['entry'][0]['changes'][0]['value']['messages'][0];
        $from = $payload['entry'][0]['changes'][0]['value']['contacts'][0]['wa_id'];
        $contactName = $payload['entry'][0]['changes'][0]['value']['contacts'][0]['profile']['name'] ?? 'Unknown';

        $conversation = Conversation::firstOrCreate(
            ['channel' => 'whatsapp', 'contact_identifier' => $from],
            ['contact_name' => $contactName, 'status' => 'active', 'lifecycle_stage' => 'lead']
        );

        $body = '';
        if ($message['type'] === 'text') $body = $message['text']['body'];
        elseif (isset($message[$message['type']]['caption'])) $body = $message[$message['type']]['caption'];

        Message::create([
            'conversation_id' => $conversation->id,
            'channel' => 'whatsapp',
            'direction' => 'inbound',
            'body' => $body,
            'payload' => $message,
            'from' => $from,
        ]);

        return $conversation;
    }

    public function verifyWebhook(string $mode, string $token, string $challenge): ?string
    {
        if ($mode === 'subscribe' && $token === config('services.whatsapp.webhook_verify_token')) {
            return $challenge;
        }
        return null;
    }

    private function storeOutboundMessage(string $to, string $body, string $channel, array $payload, ?int $createdBy = null): void
    {
        $conversation = Conversation::firstOrCreate(
            ['channel' => $channel, 'contact_identifier' => $to],
            ['status' => 'active', 'lifecycle_stage' => 'lead']
        );

        Message::create([
            'conversation_id' => $conversation->id,
            'channel' => $channel,
            'direction' => 'outbound',
            'body' => $body,
            'payload' => $payload,
            'from' => 'system',
            'created_by' => $createdBy,
        ]);
    }
}
