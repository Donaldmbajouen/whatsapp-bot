@extends('layouts.app')
@section('title', 'Nouvelle FAQ')

@section('content')
<h1 class="text-2xl font-bold mb-6">Nouvelle FAQ</h1>

<form action="{{ route('faq.store') }}" method="POST" class="bg-white rounded shadow p-6 space-y-4">
    @csrf
    @include('faq._form')
    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Enregistrer</button>
    <a href="{{ route('faq.index') }}" class="ml-3 text-gray-500 hover:underline">Annuler</a>
</form>
@endsection
