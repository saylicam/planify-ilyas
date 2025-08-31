{{-- resources/views/market/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Marché de créneaux')

@section('content')
    <div class="py-4 sm:py-6">
        <div class="max-w-5xl mx-auto px-2 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-3 rounded-md bg-emerald-50 text-emerald-700 px-3 py-2">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-3 rounded-md bg-red-50 text-red-700 px-3 py-2">
                    {{ session('error') }}
                </div>
            @endif

            <h1 class="text-2xl font-bold mb-4">Marché de créneaux</h1>

            <div class="space-y-3">
                @forelse($shifts as $s)
                    <div class="bg-white border rounded-lg p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <div class="font-semibold">
                                {{ $s->role }} — {{ $s->site?->name }}
                            </div>
                            <div class="text-sm text-gray-600">
                                {{ $s->starts_at->translatedFormat('D d M Y H:i') }} – {{ $s->ends_at->format('H:i') }}
                            </div>
                            <div class="mt-1 text-xs">
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $s->remaining }} place(s) restante(s) / cap. {{ $s->capacity ?? 1 }}
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                            @if($s->already_claimed)
                                <form action="{{ route('market.unclaim', $s) }}" method="POST">
                                    @csrf
                                    <button class="w-full sm:w-auto px-3 py-2 rounded-md border text-red-600 border-red-300 hover:bg-red-50">
                                        Annuler
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('market.claim', $s) }}" method="POST">
                                    @csrf
                                    <button @disabled($s->remaining === 0)
                                            class="w-full sm:w-auto px-3 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-40 disabled:cursor-not-allowed">
                                        Réclamer
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-gray-500 text-sm">Aucun shift à venir.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
