@extends('layouts.app')
@section('title', 'Modifier FAQ')

@section('content')
<h1 class="text-2xl font-bold mb-6">Modifier la FAQ</h1>

<form action="{{ route('faq.update', $faq) }}" method="POST" class="bg-white rounded shadow p-6 space-y-4 mb-8">
    @csrf @method('PUT')
    @include('faq._form')
    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Mettre à jour</button>
    <a href="{{ route('faq.index') }}" class="ml-3 text-gray-500 hover:underline">Annuler</a>
</form>

{{-- Médias liés --}}
<div class="bg-white rounded shadow p-6">
    <h2 class="text-lg font-bold mb-4">Médias attachés à cette réponse</h2>

    @forelse($faq->media as $media)
    <div class="flex items-center justify-between border rounded p-3 mb-2">
        <div class="flex items-center gap-3">
            <span class="text-2xl">
                @if($media->type === 'image') 🖼️
                @elseif($media->type === 'video') 🎥
                @elseif($media->type === 'audio') 🎙️
                @else 📍
                @endif
            </span>
            <div>
                <p class="font-medium text-sm capitalize">{{ $media->type }}</p>
                @if($media->type === 'location')
                    <p class="text-xs text-gray-500">{{ $media->location_name }} ({{ $media->latitude }}, {{ $media->longitude }})</p>
                @else
                    <p class="text-xs text-gray-500 truncate max-w-xs">{{ $media->url ?? $media->path }}</p>
                    @if($media->caption) <p class="text-xs text-gray-400">{{ $media->caption }}</p> @endif
                @endif
            </div>
        </div>
        <form action="{{ route('faq.media.destroy', $media) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
            @csrf @method('DELETE')
            <button class="text-red-500 text-sm hover:underline">Supprimer</button>
        </form>
    </div>
    @empty
    <p class="text-gray-400 text-sm mb-4">Aucun média pour l'instant.</p>
    @endforelse

    {{-- Formulaire ajout média --}}
    <form action="{{ route('faq.media.store', $faq) }}" method="POST" enctype="multipart/form-data" class="mt-4 border-t pt-4 space-y-3">
        @csrf
        <p class="font-semibold text-sm text-gray-700">Ajouter un média</p>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded text-sm">
                @foreach($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif

        <div class="flex gap-3 flex-wrap">
            <div>
                <label class="block text-xs text-gray-600 mb-1">Type</label>
                <select name="type" id="media_type" onchange="toggleMediaFields()"
                    class="border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="image">🖼️ Image</option>
                    <option value="video">🎥 Vidéo</option>
                    <option value="audio">🎙️ Audio</option>
                    <option value="location">📍 Position</option>
                </select>
            </div>
        </div>

        <div id="field_file_url" class="space-y-2">
            <div>
                <label class="block text-xs text-gray-600 mb-1">Uploader un fichier</label>
                <input type="file" name="file" class="text-sm">
            </div>
            <div>
                <label class="block text-xs text-gray-600 mb-1">Ou URL externe</label>
                <input type="url" name="url" placeholder="https://..." class="border rounded px-3 py-2 text-sm w-full focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>
            <div>
                <label class="block text-xs text-gray-600 mb-1">Légende (optionnel)</label>
                <input type="text" name="caption" placeholder="Ex: Notre carte du jour" class="border rounded px-3 py-2 text-sm w-full focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>
        </div>

        <div id="field_location" class="space-y-2 hidden">
            <div class="flex gap-3">
                <div class="flex-1">
                    <label class="block text-xs text-gray-600 mb-1">Latitude</label>
                    <input type="text" name="latitude" placeholder="Ex: 5.3600" class="border rounded px-3 py-2 text-sm w-full focus:outline-none focus:ring-2 focus:ring-green-400">
                </div>
                <div class="flex-1">
                    <label class="block text-xs text-gray-600 mb-1">Longitude</label>
                    <input type="text" name="longitude" placeholder="Ex: -4.0083" class="border rounded px-3 py-2 text-sm w-full focus:outline-none focus:ring-2 focus:ring-green-400">
                </div>
            </div>
            <div>
                <label class="block text-xs text-gray-600 mb-1">Nom du lieu</label>
                <input type="text" name="location_name" placeholder="Ex: Restaurant Le Baobab" class="border rounded px-3 py-2 text-sm w-full focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Ajouter le média</button>
    </form>
</div>

<script>
function toggleMediaFields() {
    const type = document.getElementById('media_type').value;
    document.getElementById('field_file_url').classList.toggle('hidden', type === 'location');
    document.getElementById('field_location').classList.toggle('hidden', type !== 'location');
}
</script>
@endsection
