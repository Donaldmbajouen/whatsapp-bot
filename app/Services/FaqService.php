<?php

namespace App\Services;

use App\Models\Faq;
use Illuminate\Support\Facades\Log;

class FaqService
{
    public function __construct(private GroqService $groq) {}

    /**
     * Retourne la FAQ matchée (avec ses médias) ou null
     */
    public function findMatchWithFaq(string $userMessage): ?Faq
    {
        $faqs = Faq::where('active', true)->with('media')->get();

        if ($faqs->isEmpty()) return null;

        $faqList = $faqs->map(fn($faq, $i) => ($i + 1) . ". {$faq->question}")->implode("\n");

        $prompt = <<<PROMPT
Voici une liste de questions FAQ numérotées :
{$faqList}

Message du client : "{$userMessage}"

Si le message correspond clairement à l'une des questions FAQ (même formulé différemment), réponds UNIQUEMENT avec le numéro correspondant (ex: 3).
Si aucune question ne correspond, réponds UNIQUEMENT avec : 0
PROMPT;

        $result = $this->groq->rawCompletion($prompt, temperature: 0.0, maxTokens: 5);
        $index = (int) trim($result ?? '0');

        Log::info('FAQ match result', ['index' => $index, 'message' => $userMessage]);

        if ($index > 0 && $index <= $faqs->count()) {
            return $faqs[$index - 1];
        }

        return null;
    }

    /**
     * Wrapper simple qui retourne juste la réponse texte
     */
    public function findMatch(string $userMessage): ?string
    {
        return $this->findMatchWithFaq($userMessage)?->answer;
    }

    /**
     * Génère et sauvegarde l'embedding d'une FAQ (no-op, conservé pour compatibilité)
     */
    public function generateEmbedding(Faq $faq): void
    {
        // Pas d'embedding avec Groq, le matching est fait via LLM
    }
}
