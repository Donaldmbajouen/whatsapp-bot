<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Database\Seeder;

class ConversationSeeder extends Seeder
{
    public function run(): void
    {
        $conversations = [
            [
                'phone_number' => '2250700000001@c.us',
                'chat_id' => '2250700000001@c.us',
                'messages' => [
                    ['direction' => 'inbound',  'content' => 'Bonjour, vous êtes ouverts aujourd\'hui ?', 'source' => null],
                    ['direction' => 'outbound', 'content' => "Nous sommes ouverts :\n📅 Lundi - Samedi : 11h00 - 22h30\n📅 Dimanche : 12h00 - 21h00", 'source' => 'faq'],
                    ['direction' => 'inbound',  'content' => 'Merci ! Vous faites la livraison ?', 'source' => null],
                    ['direction' => 'outbound', 'content' => "Oui, nous livrons dans un rayon de 5 km 🛵\nFrais : 1 500 FCFA", 'source' => 'faq'],
                ],
            ],
            [
                'phone_number' => '2250700000002@c.us',
                'chat_id' => '2250700000002@c.us',
                'messages' => [
                    ['direction' => 'inbound',  'content' => 'C\'est quoi votre spécialité ?', 'source' => null],
                    ['direction' => 'outbound', 'content' => "Notre star c'est le 🐟 Thiéboudienne (riz au poisson) à 8 000 FCFA !\nLe Yassa Poulet et le Mafé sont aussi très appréciés.", 'source' => 'faq'],
                    ['direction' => 'inbound',  'content' => 'Est-ce que vous avez du thiébou dieune avec du capitaine ?', 'source' => null],
                    ['direction' => 'outbound', 'content' => "Oui, notre Thiéboudienne est préparée avec du poisson frais, souvent du capitaine ou du thiof selon l'arrivage du jour. Je vous recommande d'appeler pour confirmer la disponibilité.", 'source' => 'gemini'],
                ],
            ],
            [
                'phone_number' => '2250700000003@c.us',
                'chat_id' => '2250700000003@c.us',
                'messages' => [
                    ['direction' => 'inbound',  'content' => 'Je veux réserver pour 15 personnes samedi soir', 'source' => null],
                    ['direction' => 'outbound', 'content' => "Pour réserver une table, appelez-nous au 📞 +225 07 00 00 00\nNous acceptons les groupes à partir de 10 personnes.", 'source' => 'faq'],
                ],
            ],
        ];

        foreach ($conversations as $data) {
            $conv = Conversation::create([
                'phone_number' => $data['phone_number'],
                'chat_id' => $data['chat_id'],
            ]);

            foreach ($data['messages'] as $i => $msg) {
                Message::create([
                    'conversation_id' => $conv->id,
                    'direction' => $msg['direction'],
                    'content' => $msg['content'],
                    'source' => $msg['source'],
                    'created_at' => now()->subMinutes(count($data['messages']) - $i),
                    'updated_at' => now()->subMinutes(count($data['messages']) - $i),
                ]);
            }
        }

        $this->command->info('✅ 3 conversations de démo créées.');
    }
}
