<?php

namespace App\Http\Controllers;

use App\Models\BusinessContext;
use App\Models\Conversation;
use App\Models\Faq;
use App\Models\Message;
use App\Services\DeliveryFlowService;
use App\Services\FaqService;
use App\Services\GroqService;
use App\Services\GreenApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(
        private GreenApiService $greenApi,
        private FaqService $faqService,
        private GroqService $groq,
        private DeliveryFlowService $deliveryFlow,
    ) {}

    public function handle(Request $request)
    {
        $payload = $request->all();
        Log::info('Webhook received', $payload);

        $parsed = $this->greenApi->parseWebhook($payload);

        if (!$parsed || !$parsed['chatId'] || !$parsed['message']) {
            return response()->json(['status' => 'ignored']);
        }

        ['chatId' => $chatId, 'phoneNumber' => $phone, 'message' => $userMessage] = $parsed;

        $isNew = !Conversation::where('chat_id', $chatId)->exists();

        $conversation = Conversation::firstOrCreate(
            ['chat_id' => $chatId],
            ['phone_number' => $phone ?? $chatId, 'welcomed' => false]
        );

        Message::create([
            'conversation_id' => $conversation->id,
            'direction' => 'inbound',
            'content' => $userMessage,
        ]);

        $context = BusinessContext::first();

        // Message d'accueil pour les nouveaux clients
        if ($isNew && $context?->welcome_message) {
            $this->greenApi->sendMessage($chatId, $context->welcome_message);
            if ($context->welcome_voice_path) {
                $this->greenApi->sendFile($chatId, asset('storage/' . $context->welcome_voice_path), 'audio');
            }
            $conversation->update(['welcomed' => true]);
        }

        // Si le client est dans un flow actif, on le continue
        if ($conversation->isInFlow()) {
            $reply = match($conversation->flow) {
                'delivery' => $this->deliveryFlow->handle($conversation, $userMessage),
                default    => null,
            };

            if ($reply) {
                $this->greenApi->sendMessage($chatId, $reply);
                Message::create([
                    'conversation_id' => $conversation->id,
                    'direction' => 'outbound',
                    'content' => $reply,
                    'source' => 'system',
                ]);
                return response()->json(['status' => 'ok']);
            }
        }

        // Matching FAQ
        $matchedFaq = $this->faqService->findMatchWithFaq($userMessage);
        $reply = $matchedFaq?->answer;
        $source = 'faq';

        // Si c'est la FAQ livraison → envoie la réponse puis démarre le flow
        if ($matchedFaq && str_contains(strtolower($matchedFaq->question), 'livraison')) {
            $this->greenApi->sendMessage($chatId, $reply);
            Message::create(['conversation_id' => $conversation->id, 'direction' => 'outbound', 'content' => $reply, 'source' => 'faq']);

            $flowReply = $this->deliveryFlow->start($conversation);
            $this->greenApi->sendMessage($chatId, $flowReply);
            Message::create(['conversation_id' => $conversation->id, 'direction' => 'outbound', 'content' => $flowReply, 'source' => 'system']);

            return response()->json(['status' => 'ok']);
        }

        // Fallback Groq
        if (!$reply) {
            $reply = $this->groq->generateResponse($userMessage, $context?->toPromptContext() ?? '');
            $source = 'groq';
        }

        if (!$reply) {
            $reply = "Désolé, je n'ai pas pu traiter votre demande. Veuillez réessayer.";
            $source = 'system';
        }

        $this->greenApi->sendMessage($chatId, $reply);

        if ($matchedFaq) {
            $this->sendFaqMedia($chatId, $matchedFaq);
        }

        Message::create([
            'conversation_id' => $conversation->id,
            'direction' => 'outbound',
            'content' => $reply,
            'source' => $source,
        ]);

        return response()->json(['status' => 'ok']);
    }

    private function sendFaqMedia(string $chatId, Faq $faq): void
    {
        foreach ($faq->media as $media) {
            match ($media->type) {
                'location' => $this->greenApi->sendLocation(
                    $chatId,
                    $media->latitude,
                    $media->longitude,
                    $media->location_name
                ),
                default => ($media->getPublicUrl()
                    ? $this->greenApi->sendFile($chatId, $media->getPublicUrl(), $media->type, $media->caption)
                    : null),
            };
        }
    }
}
