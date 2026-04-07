<?php

use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

// Webhook Green API — pas d'auth, Green API envoie les messages ici
Route::post('webhook/greenapi', [WebhookController::class, 'handle']);
