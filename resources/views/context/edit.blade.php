@extends('layouts.app')
@section('title', 'Contexte du restaurant')

@section('content')
<h1 class="text-2xl font-bold mb-6">Contexte du restaurant</h1>
<p class="text-gray-500 text-sm mb-4">Ces informations sont transmises à l'IA pour personnaliser ses réponses.</p>

<form action="{{ route('context.update') }}" method="POST" class="bg-white rounded shadow p-6 space-y-4">
    @csrf @method('PUT')

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nom du restaurant *</label>
        <input type="text" name="business_name" value="{{ old('business_name', $context->business_name ?? '') }}"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400" required>
        @error('business_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
        <textarea name="description" rows="2"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
            placeholder="Ex: Restaurant de cuisine africaine au cœur de Paris.">{{ old('description', $context->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Menu / Carte</label>
        <textarea name="menu" rows="5"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
            placeholder="Listez vos plats, prix, spécialités...">{{ old('menu', $context->menu ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Horaires</label>
        <input type="text" name="hours" value="{{ old('hours', $context->hours ?? '') }}"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
            placeholder="Ex: Lun-Sam 11h-22h, Dim 12h-20h">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Adresse / Localisation</label>
        <input type="text" name="location" value="{{ old('location', $context->location ?? '') }}"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
            placeholder="Ex: 12 rue de la Paix, Paris 75001">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Informations supplémentaires</label>
        <textarea name="extra_info" rows="3"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
            placeholder="Livraison, réservation, parking, etc.">{{ old('extra_info', $context->extra_info ?? '') }}</textarea>
    </div>

    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Enregistrer</button>
</form>
@endsection
