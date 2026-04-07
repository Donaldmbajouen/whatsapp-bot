@extends('layouts.app')
@section('title', 'Conversation')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('conversations.index') }}" class="text-gray-500 hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold">📱 {{ $conversation->phone_number }}</h1>
</div>

<div class="space-y-3">
@foreach($messages as $msg)
    <div class="flex {{ $msg->direction === 'inbound' ? 'justify-start' : 'justify-end' }}">
        <div class="max-w-sm px-4 py-2 rounded-2xl text-sm
            {{ $msg->direction === 'inbound'
                ? 'bg-white text-gray-800 shadow'
                : 'bg-green-500 text-white' }}">
            <p>{{ $msg->content }}</p>
            <p class="text-xs mt-1 opacity-60 flex justify-between gap-3">
                <span>{{ $msg->created_at->format('H:i') }}</span>
                @if($msg->source)
                    <span>via {{ $msg->source }}</span>
                @endif
            </p>
        </div>
    </div>
@endforeach
</div>
@endsection
