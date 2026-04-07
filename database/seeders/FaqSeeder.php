<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqMedia;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        // Vide les tables dans le bon ordre
        FaqMedia::query()->delete();
        Faq::query()->delete();

        $faqs = [
            [
                'question' => 'Quels sont vos horaires d\'ouverture ?',
                'answer' => "Nous sommes ouverts :\n📅 Lundi - Samedi : 11h00 - 22h30\n📅 Dimanche : 12h00 - 21h00\nFermé les jours fériés.",
                'media' => [],
            ],
            [
                'question' => 'Où êtes-vous situés ?',
                'answer' => "📍 Nous sommes situés Rue des Jardins, Plateau, Abidjan.\nEn face du marché central. Parking disponible sur place.",
                'media' => [
                    [
                        'type' => 'location',
                        'latitude' => 5.3600,
                        'longitude' => -4.0083,
                        'location_name' => 'Restaurant Le Baobab',
                    ],
                ],
            ],
            [
                'question' => 'Faites-vous la livraison ?',
                'answer' => "Oui, nous livrons dans un rayon de 5 km autour du restaurant 🛵\nFrais de livraison : 1 500 FCFA\nPour commander, envoyez-nous votre adresse et votre commande ici.",
                'media' => [],
            ],
            [
                'question' => 'Quels modes de paiement acceptez-vous ?',
                'answer' => "Nous acceptons :\n💵 Espèces\n📱 Orange Money\n📱 MTN MoMo\n💳 Carte bancaire",
                'media' => [],
            ],
            [
                'question' => 'Comment faire une réservation ?',
                'answer' => "Pour réserver une table, appelez-nous au 📞 +225 07 00 00 00\nLa réservation est recommandée le week-end. Nous acceptons les groupes à partir de 10 personnes.",
                'media' => [
                    [
                        'type' => 'video',
                        'url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                        'caption' => 'Découvrez notre restaurant 🎥',
                    ],
                ],
            ],
            [
                'question' => 'Quel est votre plat le plus populaire ?',
                'answer' => "Notre star c'est le 🐟 Thiéboudienne (riz au poisson) à 8 000 FCFA !\nLe Yassa Poulet et le Mafé sont aussi très appréciés. Tous nos plats sont préparés avec des ingrédients frais.",
                'media' => [
                    [
                        'type' => 'image',
                        'url' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80',
                        'caption' => 'Nos plats signature 🍽️',
                    ],
                ],
            ],
            [
                'question' => 'Avez-vous des options végétariennes ?',
                'answer' => "Oui, nous proposons quelques options végétariennes comme l'Alloco, la Salade de Gombos et certains plats peuvent être adaptés. N'hésitez pas à nous le préciser lors de votre commande.",
                'media' => [],
            ],
            [
                'question' => 'Combien coûte un repas en moyenne ?',
                'answer' => "Nos plats principaux sont entre 5 000 et 8 000 FCFA 🍽️\nUn repas complet (plat + boisson + dessert) revient en moyenne à 10 000 - 12 000 FCFA par personne.",
                'media' => [
                    [
                        'type' => 'image',
                        'url' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800&q=80',
                        'caption' => 'Notre carte des prix 💰',
                    ],
                ],
            ],
            [
                'question' => 'Proposez-vous des menus pour les groupes ?',
                'answer' => "Oui ! Nous avons des formules groupes à partir de 10 personnes 🎉\nContactez-nous au +225 07 00 00 00 pour un devis personnalisé selon vos besoins.",
                'media' => [],
            ],
            [
                'question' => 'Peut-on commander à emporter ?',
                'answer' => "Absolument ! Les commandes à emporter sont disponibles pendant nos heures d'ouverture 📦\nPassez votre commande ici ou appelez-nous 15 minutes avant votre arrivée.",
                'media' => [
                    [
                        'type' => 'audio',
                        'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                        'caption' => 'Message de bienvenue 🎙️',
                    ],
                ],
            ],
        ];

        foreach ($faqs as $data) {
            $mediaItems = $data['media'];
            unset($data['media']);

            $faq = Faq::create($data + ['active' => true]);

            foreach ($mediaItems as $media) {
                $faq->media()->create($media);
            }

            $this->command->info("✅ FAQ créée : {$faq->question}" . (count($mediaItems) ? ' + ' . count($mediaItems) . ' média(s)' : ''));
        }

        $this->command->info('🎉 ' . count($faqs) . ' FAQs créées avec leurs médias.');
    }
}
