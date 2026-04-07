<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    private string $apiKey;
    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }

    /**
     * Génère un embedding vectoriel pour un texte donné
     */
    public function embed(string $text): ?array
    {
        $response = Http::post("{$this->baseUrl}/models/gemini-embedding-001:embedContent?key={$this->apiKey}", [
            'model' => 'models/gemini-embedding-001',
            'content' => ['parts' => [['text' => $text]]],
        ]);

        if ($response->failed()) {
            Log::error('Gemini embed error', ['response' => $response->body()]);
            return null;
        }

        return $response->json('embedding.values');
    }

    /**
     * Génère une réponse avec contexte business
     */
    public function generateResponse(string $userMessage, string $businessContext): ?string
    {
        $systemPrompt = <<<PROMPT
Tu es un assistant virtuel pour un restaurant. Réponds uniquement en te basant sur les informations fournies.
Sois concis, poli et naturel. Si tu ne sais pas, dis-le honnêtement.

Informations sur le restaurant :
{$businessContext}
PROMPT;

        $response = Http::post("{$this->baseUrl}/models/gemini-2.5-flash:generateContent?key={$this->apiKey}", [
            'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => $userMessage]]]
            ],
            'generationConfig' => [
                'temperature' => 0.4,
                'maxOutputTokens' => 300,
            ],
        ]);

        if ($response->failed()) {
            Log::error('Gemini generate error', ['response' => $response->body()]);
            return null;
        }

        return $response->json('candidates.0.content.parts.0.text');
    }
}
