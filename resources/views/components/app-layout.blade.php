{{-- Composant de layout (utilise {{ $slot }}) --}}
@props(['title' => trim($__env->yieldContent('title', 'Planify'))])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50">
    {{-- ta barre latérale / header si tu en as une --}}
    @include('partials.sidebar') {{-- si tu l'utilises --}}
    <div class="min-h-screen">
        {{-- Flash messages (optionnel) --}}
        @if (session('success') || session('error') || session('warning'))
            <div class="max-w-6xl mx-auto p-4">
                @if (session('success'))
                    <div class="mb-3 rounded border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-2">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('warning'))
                    <div class="mb-3 rounded border border-amber-200 bg-amber-50 text-amber-800 px-4 py-2">
                        {{ session('warning') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-3 rounded border border-red-200 bg-red-50 text-red-800 px-4 py-2">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        @endif

        <main class="p-6">
           {{ $slot }}


        </main>
    </div>
</body>
</html>
