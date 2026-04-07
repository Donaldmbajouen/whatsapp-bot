<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WhatsApp Bot — @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<nav class="bg-green-600 text-white px-6 py-3 flex items-center gap-6 shadow">
    <span class="font-bold text-lg">🤖 WhatsApp Bot</span>
    <a href="{{ route('faq.index') }}" class="hover:underline">FAQ</a>
    <a href="{{ route('conversations.index') }}" class="hover:underline">Conversations</a>
    <a href="{{ route('context.edit') }}" class="hover:underline">Contexte</a>
</nav>

<main class="max-w-4xl mx-auto py-8 px-4">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

</body>
</html>
