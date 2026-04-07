@extends('layouts.app')
@section('title', 'FAQ')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Questions / Réponses</h1>
    <a href="{{ route('faq.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">+ Ajouter</a>
</div>

@forelse($faqs as $faq)
<div class="bg-white rounded shadow p-4 mb-3">
    <div class="flex justify-between items-start">
        <div class="flex-1">
            <p class="font-semibold text-gray-800">{{ $faq->question }}</p>
            <p class="text-gray-600 text-sm mt-1">{{ $faq->answer }}</p>
        </div>
        <div class="flex items-center gap-3 ml-4">
            <span class="text-xs px-2 py-1 rounded {{ $faq->active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-500' }}">
                {{ $faq->active ? 'Actif' : 'Inactif' }}
            </span>
            <a href="{{ route('faq.edit', $faq) }}" class="text-blue-600 text-sm hover:underline">Modifier</a>
            <form action="{{ route('faq.destroy', $faq) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                @csrf @method('DELETE')
                <button class="text-red-500 text-sm hover:underline">Supprimer</button>
            </form>
        </div>
    </div>
    @if(!$faq->embedding)
        <p class="text-xs text-orange-500 mt-1">⚠ Embedding non généré</p>
    @endif
</div>
@empty
<p class="text-gray-500">Aucune FAQ pour l'instant.</p>
@endforelse
@endsection
