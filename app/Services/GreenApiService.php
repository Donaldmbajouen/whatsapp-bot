<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GreenApiService
{
    private string $instanceId;
    private string $apiToken;
    private string $baseUrl;

    public function __construct()
    {
        $this->instanceId = config('services.greenapi.instance_id');
        $this->apiToken = config('services.greenapi.api_token');
        $this->baseUrl = "https://api.green-api.com/waInstance{$this->instanceId}";
    }

    /**
     * Envoie un message texte via Green API
     */
    public function sendMessage(string $chatId, string $message): bool
    {
        $response = Http::post("{$this->baseUrl}/sendMessage/{$this->apiToken}", [
            'chatId' => $chatId,
            'message' => $message,
        ]);

        if ($response->failed()) {
            Log::error('GreenAPI send error', ['chatId' => $chatId, 'response' => $response->body()]);
            return false;
        }

        return true;
    }

    /**
     * Envoie un fichier (image/video/audio) via URL
     */
    public function sendFile(string $chatId, string $fileUrl, string $type, ?string $caption = null): bool
    {
        $endpoint = match($type) {
            'audio' => 'sendFileByUrl',
            default => 'sendFileByUrl',
        };

        $response = Http::post("{$this->baseUrl}/{$endpoint}/{$this->apiToken}", [
            'chatId'  => $chatId,
            'urlFile' => $fileUrl,
            'fileName' => basename(parse_url($fileUrl, PHP_URL_PATH)) ?: 'file',
            'caption' => $caption ?? '',
        ]);

        if ($response->failed()) {
            Log::error('GreenAPI sendFile error', ['chatId' => $chatId, 'response' => $response->body()]);
            return false;
        }

        return true;
    }

    /**
     * Envoie une position GPS
     */
    public function sendLocation(string $chatId, float $lat, float $lng, ?string $name = null): bool
    {
        $response = Http::post("{$this->baseUrl}/sendLocation/{$this->apiToken}", [
            'chatId'    => $chatId,
            'latitude'  => $lat,
            'longitude' => $lng,
            'nameLocation' => $name ?? '',
        ]);

        if ($response->failed()) {
            Log::error('GreenAPI sendLocation error', ['chatId' => $chatId, 'response' => $response->body()]);
            return false;
        }

        return true;
    }

    /**
     * Parse le payload webhook de Green API
     * Retourne [chatId, phoneNumber, message] ou null si pas un message texte
     */
    public function parseWebhook(array $payload): ?array
    {
        if (($payload['typeWebhook'] ?? '') !== 'incomingMessageReceived') {
            return null;
        }

        $messageData = $payload['messageData'] ?? [];

        if (($messageData['typeMessage'] ?? '') !== 'textMessage') {
            return null; // on gère uniquement le texte pour le MVP
        }

        return [
            'chatId' => $payload['senderData']['chatId'] ?? null,
            'phoneNumber' => $payload['senderData']['sender'] ?? null,
            'message' => $messageData['textMessageData']['textMessage'] ?? null,
        ];
    }
}
