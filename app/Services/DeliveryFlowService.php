<?php

namespace App\Services;

use App\Models\Conversation;
use Illuminate\Support\Facades\Log;

class DeliveryFlowService
{
    // Étapes du flow dans l'ordre
    const STEPS = ['name', 'phone', 'address', 'order', 'confirm'];

    const QUESTIONS = [
        'name'    => "Parfait ! Pour préparer votre livraison, j'ai besoin de quelques infos.\n\n👤 Quel est votre nom ?",
        'phone'   => "📞 Quel est votre numéro de téléphone pour la livraison ?",
        'address' => "📍 Quelle est votre adresse de livraison ? (quartier, rue, point de repère)",
        'order'   => "🍽️ Que souhaitez-vous commander ? (listez vos plats)",
        'confirm' => null, // généré dynamiquement
    ];

    public function __construct(private GreenApiService $greenApi, private GroqService $groq) {}

    /**
     * Démarre le flow de livraison
     */
    public function start(Conversation $conversation): string
    {
        $conversation->update([
            'flow' => 'delivery',
            'flow_step' => 'name',
            'flow_data' => [],
        ]);

        return self::QUESTIONS['name'];
    }

    /**
     * Traite la réponse du client selon l'étape courante
     * Retourne la prochaine question ou null si flow terminé
     */
    public function handle(Conversation $conversation, string $userMessage): ?string
    {
        $step = $conversation->flow_step;

        // Sauvegarde la réponse de l'étape courante
        if ($step !== 'confirm') {
            $conversation->setFlowData($step, $userMessage);
        }

        // Étape confirmation — client dit oui ou non
        if ($step === 'confirm') {
            return $this->handleConfirmation($conversation, $userMessage);
        }

        // Passe à l'étape suivante
        $nextStep = $this->nextStep($step);

        if ($nextStep === 'confirm') {
            $conversation->update(['flow_step' => 'confirm']);
            return $this->buildConfirmationMessage($conversation->fresh()->flow_data);
        }

        $conversation->update(['flow_step' => $nextStep]);
        return self::QUESTIONS[$nextStep];
    }

    private function handleConfirmation(Conversation $conversation, string $userMessage): ?string
    {
        $positive = $this->groq->rawCompletion(
            "Le client répond à une confirmation de commande. Sa réponse : \"{$userMessage}\". Est-ce une confirmation positive (oui/ok/confirme/c'est bon) ? Réponds uniquement par: OUI ou NON",
            temperature: 0.0,
            maxTokens: 5
        );

        if (str_contains(strtoupper($positive ?? ''), 'OUI')) {
            $this->sendOrderToRestaurant($conversation);
            $conversation->clearFlow();
            return "✅ Votre commande a été transmise au restaurant !\nNous vous contacterons sous peu pour confirmer la livraison. Merci 🙏";
        } else {
            $conversation->clearFlow();
            return "Pas de problème, commande annulée. N'hésitez pas à revenir quand vous voulez ! 😊";
        }
    }

    private function buildConfirmationMessage(array $data): string
    {
        return "📋 *Récapitulatif de votre commande :*\n\n"
            . "👤 Nom : " . ($data['name'] ?? '-') . "\n"
            . "📞 Téléphone : " . ($data['phone'] ?? '-') . "\n"
            . "📍 Adresse : " . ($data['address'] ?? '-') . "\n"
            . "🍽️ Commande : " . ($data['order'] ?? '-') . "\n\n"
            . "Confirmez-vous cette commande ? (Oui / Non)";
    }

    private function sendOrderToRestaurant(Conversation $conversation): void
    {
        $notifyNumber = config('services.greenapi.notify_number');

        if (!$notifyNumber) {
            Log::warning('GREENAPI_NOTIFY_NUMBER non configuré — commande non transmise.');
            return;
        }

        $data = $conversation->flow_data ?? [];

        $summary = "🔔 *Nouvelle commande de livraison !*\n\n"
            . "👤 Client : " . ($data['name'] ?? '-') . "\n"
            . "📞 Tél : " . ($data['phone'] ?? '-') . "\n"
            . "📍 Adresse : " . ($data['address'] ?? '-') . "\n"
            . "🍽️ Commande : " . ($data['order'] ?? '-') . "\n"
            . "💬 WhatsApp client : " . $conversation->phone_number . "\n"
            . "🕐 " . now()->format('d/m/Y H:i');

        $this->greenApi->sendMessage($notifyNumber, $summary);

        Log::info('Order sent to restaurant', ['data' => $data, 'notify' => $notifyNumber]);
    }

    private function nextStep(string $current): string
    {
        $index = array_search($current, self::STEPS);
        return self::STEPS[$index + 1] ?? 'confirm';
    }
}
