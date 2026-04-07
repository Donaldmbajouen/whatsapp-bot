<?php

namespace Database\Seeders;

use App\Models\BusinessContext;
use Illuminate\Database\Seeder;

class BusinessContextSeeder extends Seeder
{
    public function run(): void
    {
        BusinessContext::updateOrCreate(['id' => 1], [
            'business_name' => 'Restaurant Le Baobab',
            'description' => 'Restaurant de cuisine africaine authentique, spécialisé dans les plats sénégalais et ivoiriens. Ambiance chaleureuse, idéal pour les familles et les groupes.',
            'menu' => <<<MENU
🍽️ PLATS PRINCIPAUX
- Thiéboudienne (riz au poisson) : 8 000 FCFA
- Yassa Poulet (poulet mariné aux oignons et citron) : 7 500 FCFA
- Mafé (ragoût d'arachide) : 7 000 FCFA
- Attiéké Poisson Braisé : 6 500 FCFA
- Kedjenou de Poulet : 7 500 FCFA
- Alloco + Poisson Frit : 5 000 FCFA

🥗 ENTRÉES
- Salade de Gombos : 2 500 FCFA
- Accras de Crevettes : 3 000 FCFA

🥤 BOISSONS
- Bissap (jus d'hibiscus) : 1 000 FCFA
- Gingembre frais : 1 000 FCFA
- Eau minérale : 500 FCFA
- Jus de fruits naturels : 1 500 FCFA

🍮 DESSERTS
- Thiakry (dessert au mil) : 2 000 FCFA
- Salade de fruits : 1 500 FCFA
MENU,
            'hours' => 'Lundi - Samedi : 11h00 - 22h30 | Dimanche : 12h00 - 21h00 | Fermé les jours fériés',
            'location' => 'Rue des Jardins, Plateau, Abidjan. En face du marché central, parking disponible.',
            'extra_info' => <<<INFO
- Livraison disponible dans un rayon de 5 km (frais : 1 500 FCFA)
- Réservation de table recommandée le week-end (appelez le +225 07 00 00 00)
- Commandes à emporter acceptées
- Menus groupes disponibles à partir de 10 personnes
- Paiement : espèces, Mobile Money (Orange Money, MTN MoMo), carte bancaire
INFO,
        ]);
    }
}
