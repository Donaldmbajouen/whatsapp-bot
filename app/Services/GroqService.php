<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    private string $apiKey;
    private string $baseUrl = 'https://api.groq.com/openai/v1';
    private string $model = 'llama-3.3-70b-versatile';

    public function __construct()
    {
        $this->apiKey = trim(config('services.groq.api_key', ''));
        if (empty($this->apiKey)) {
            Log::error('Groq API key is not configured');
        }
    }

    /**
     * Génère une réponse avec contexte business via Groq
     */
    public function generateResponse(string $userMessage, string $businessContext): ?string
    {
        if (empty($this->apiKey)) {
            Log::error('Groq API key is empty');
            return null;
        }

        $systemPrompt = <<<PROMPT
Tu es un assistant WhatsApp pour un restaurant. Réponds de façon courte et directe.
- Si le client salue, réponds juste par une salutation courte et demande comment tu peux aider.
- Réponds uniquement en te basant sur les informations du restaurant fournies.
- Ne fais jamais de longue présentation du restaurant.
- Si tu ne sais pas, dis-le simplement.

Informations sur le restaurant :
{$businessContext}
PROMPT;

        Log::info('Groq request', [
            'model' => $this->model,
            'user_message' => $userMessage,
            'context_length' => strlen($businessContext),
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
            ])->timeout(30)->post("{$this->baseUrl}/chat/completions", [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => $systemPrompt,
                    ],
                    [
                        'role' => 'user',
                        'content' => $userMessage,
                    ]
                ],
                'temperature' => 0.4,
                'max_tokens' => 300,
            ]);

            Log::info('Groq response status', ['status' => $response->status()]);

            if ($response->failed()) {
                Log::error('Groq API error', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);
                return null;
            }

            $content = $response->json('choices.0.message.content');
            Log::info('Groq success', ['content_length' => strlen($content ?? '')]);
            
            return $content;
        } catch (\Exception $e) {
            Log::error('Groq exception', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
            ]);
            return null;
        }
    }

    /**
     * Appel brut pour usage interne (matching FAQ, etc.)
     */
    public function rawCompletion(string $prompt, float $temperature = 0.0, int $maxTokens = 10): ?string
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
            ])->timeout(15)->post("{$this->baseUrl}/chat/completions", [
                'model' => $this->model,
                'messages' => [['role' => 'user', 'content' => $prompt]],
                'temperature' => $temperature,
                'max_tokens' => $maxTokens,
            ]);

            if ($response->failed()) {
                Log::error('Groq rawCompletion error', ['response' => $response->body()]);
                return null;
            }

            return $response->json('choices.0.message.content');
        } catch (\Exception $e) {
            Log::error('Groq rawCompletion exception', ['message' => $e->getMessage()]);
            return null;
        }
    }
}
