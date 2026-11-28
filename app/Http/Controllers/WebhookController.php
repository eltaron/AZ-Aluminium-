<?php

namespace App\Http\Controllers;

use App\Services\Integrations\ConversationMatcher;
use App\Services\Integrations\FacebookService;
use App\Services\Integrations\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class WebhookController extends Controller
{
    public function __construct(
        private readonly WhatsAppService $whatsapp,
        private readonly FacebookService $facebook,
        private readonly ConversationMatcher $matcher,
    ) {
    }

    public function verifyWhatsApp(Request $request): Response
    {
        $challenge = $this->whatsapp->verifyWebhook(
            $request->query('hub_mode', ''),
            $request->query('hub_verify_token', ''),
            $request->query('hub_challenge', '')
        );

        if ($challenge !== null) {
            return response($challenge);
        }

        return response('Verification failed', 403);
    }

    public function handleWhatsApp(Request $request): JsonResponse
    {
        $conversation = $this->whatsapp->handleWebhook($request->all());

        if ($conversation) {
            $this->matcher->match($conversation);
        }

        return response()->json(['status' => 'ok']);
    }

    public function verifyFacebook(Request $request): Response
    {
        $challenge = $this->facebook->verifyWebhook(
            $request->query('hub_mode', ''),
            $request->query('hub_verify_token', ''),
            $request->query('hub_challenge', '')
        );

        if ($challenge !== null) {
            return response($challenge);
        }

        return response('Verification failed', 403);
    }

    public function handleFacebook(Request $request): JsonResponse
    {
        $conversation = $this->facebook->handleWebhook($request->all());

        if ($conversation) {
            $this->matcher->match($conversation);
        }

        return response()->json(['status' => 'ok']);
    }
}
