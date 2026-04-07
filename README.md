# WhatsApp Bot — Service Client Automatisé

Bot WhatsApp intelligent pour automatiser le service client d'un restaurant (ou toute autre entreprise). Répond aux clients 24h/24 via FAQ sémantique, IA générative, et gère les commandes de livraison de bout en bout.

---

## Fonctionnement

```
Message WhatsApp
    └── Green API (webhook)
            └── Flow actif ? → continue le flow (ex: livraison)
            └── Matching FAQ (Groq LLM sémantique)
                    └── Match trouvé → réponse FAQ + médias liés (image, vidéo, audio, position)
                    └── Pas de match → Groq génère une réponse avec le contexte du restaurant
```

---

## Stack

- **Laravel 12** — backend
- **Green API** — connexion WhatsApp (envoi/réception)
- **Groq (llama-3.3-70b-versatile)** — matching FAQ sémantique + génération de réponses IA
- **MySQL** — stockage conversations, FAQ, médias
- **Blade + Tailwind CDN** — interface de gestion

---

## Fonctionnalités

- Réception et réponse automatique aux messages WhatsApp
- Matching FAQ intelligent via LLM (comprend les reformulations)
- Fallback IA avec contexte personnalisé du restaurant
- Envoi de médias liés aux réponses (image, vidéo, audio, position GPS)
- Flow de commande livraison conversationnel (collecte infos → récap → confirmation → notification)
- Message d'accueil configurable pour les nouveaux clients
- Interface web pour gérer FAQ, médias et contexte du restaurant
- Historique complet des conversations

---

## Installation

### 1. Cloner et installer les dépendances

```bash
git clone <repo>
cd whatsapp-bot
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Configurer le `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=botwhat
DB_USERNAME=root
DB_PASSWORD=

GROQ_API_KEY=           # https://console.groq.com
GREENAPI_INSTANCE_ID=   # https://green-api.com
GREENAPI_API_TOKEN=
GREENAPI_NOTIFY_NUMBER= # numéro qui reçoit les commandes ex: 33612345678@c.us
```

### 3. Migrer et seeder

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 4. Lancer le serveur

```bash
php artisan serve
```

---

## Configuration WhatsApp (Green API)

1. Créer un compte sur [green-api.com](https://green-api.com)
2. Créer une instance et scanner le QR code avec WhatsApp
3. Dans les paramètres de l'instance, configurer :
   - **webhookUrl** : `https://ton-domaine.com/api/webhook/greenapi`
   - **incomingWebhook** : `yes`

Pour tester en local, exposer le serveur avec ngrok :

```bash
ngrok http 8000
# puis mettre l'URL ngrok dans APP_URL du .env et dans Green API
```

---

## Interface de gestion

| URL | Description |
|-----|-------------|
| `/faq` | Liste, ajout, modification des FAQ |
| `/faq/{id}/edit` | Modifier une FAQ + gérer ses médias |
| `/conversations` | Historique des conversations |
| `/conversations/{id}` | Détail d'une conversation |
| `/context` | Configurer le contexte du restaurant (nom, menu, horaires, etc.) |

---

## Flow de livraison

Quand un client demande une livraison, le bot déclenche automatiquement un flow conversationnel :

1. Nom du client
2. Numéro de téléphone
3. Adresse de livraison
4. Commande souhaitée
5. Récapitulatif + confirmation

À la confirmation, un résumé est envoyé automatiquement au numéro configuré dans `GREENAPI_NOTIFY_NUMBER`.

---

## Médias par réponse FAQ

Chaque FAQ peut avoir un ou plusieurs médias attachés qui sont envoyés automatiquement avec la réponse :

- **Image** — photo d'un plat, carte des prix, etc.
- **Vidéo** — présentation du restaurant
- **Audio** — message vocal
- **Position GPS** — localisation du restaurant

Gestion depuis `/faq/{id}/edit`.

---

## Variables d'environnement

| Variable | Description |
|----------|-------------|
| `GROQ_API_KEY` | Clé API Groq |
| `GREENAPI_INSTANCE_ID` | ID de l'instance Green API |
| `GREENAPI_API_TOKEN` | Token de l'instance Green API |
| `GREENAPI_NOTIFY_NUMBER` | Numéro WhatsApp qui reçoit les commandes (format: `33612345678@c.us`) |
| `FAQ_SIMILARITY_THRESHOLD` | Seuil de confiance pour le matching FAQ (défaut: `0.75`) |
| `APP_URL` | URL publique du serveur (important pour les médias uploadés) |

---

## Structure du projet

```
app/
├── Http/Controllers/
│   ├── WebhookController.php       # point d'entrée webhook Green API
│   ├── FaqController.php           # CRUD FAQ + médias
│   ├── ConversationController.php  # historique
│   └── BusinessContextController.php
├── Models/
│   ├── Faq.php
│   ├── FaqMedia.php
│   ├── Conversation.php
│   ├── Message.php
│   └── BusinessContext.php
└── Services/
    ├── GreenApiService.php         # envoi messages, fichiers, position
    ├── GroqService.php             # génération IA + matching FAQ
    ├── FaqService.php              # logique de matching
    └── DeliveryFlowService.php     # flow conversationnel livraison
```
