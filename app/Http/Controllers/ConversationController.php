<?php

namespace App\Http\Controllers;

use App\Models\Conversation;

class ConversationController extends Controller
{
    public function index()
    {
        $conversations = Conversation::withCount('messages')
            ->with('messages', fn($q) => $q->latest()->limit(1))
            ->latest()
            ->paginate(20);

        return view('conversations.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $messages = $conversation->messages()->oldest()->get();
        return view('conversations.show', compact('conversation', 'messages'));
    }
}
