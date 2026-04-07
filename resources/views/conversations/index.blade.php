@extends('layouts.app')
@section('title', 'Conversations')

@section('content')
<h1 class="text-2xl font-bold mb-6">Conversations</h1>

@forelse($conversations as $conv)
<a href="{{ route('conversations.show', $conv) }}" class="block bg-white rounded shadow p-4 mb-3 hover:bg-gray-50">
    <div class="flex justify-between items-center">
        <div>
            <p class="font-semibold text-gray-800">📱 {{ $conv->phone_number }}</p>
            @if($conv->messages->first())
                <p class="text-sm text-gray-500 mt-1 truncate">{{ $conv->messages->first()->content }}</p>
            @endif
        </div>
        <div class="text-right text-sm text-gray-400">
            <p>{{ $conv->messages_count }} messages</p>
            <p>{{ $conv->updated_at->diffForHumans() }}</p>
        </div>
    </div>
</a>
@empty
<p class="text-gray-500">Aucune conversation pour l'instant.</p>
@endforelse

{{ $conversations->links() }}
@endsection
