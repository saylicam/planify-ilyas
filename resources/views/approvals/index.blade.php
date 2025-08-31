{{-- resources/views/approvals/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Demandes à valider')

@section('content')
    <div class="max-w-4xl mx-auto px-2 sm:px-0">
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

        <h1 class="text-2xl font-semibold mb-4">Demandes en attente</h1>

        @forelse($pending as $b)
            @php
                $cap = max(1, (int) ($b->shift->capacity ?? 1));
                $approvedCount = $b->shift->bookings->where('status', 1)->count();
                $remaining = max(0, $cap - $approvedCount);
            @endphp

            <div class="bg-white border rounded-lg p-4 mb-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="font-medium">
                            {{ $b->user->name }} demande: {{ $b->shift->role }} — {{ $b->shift->site?->name }}
                        </div>
                        <div class="text-sm text-gray-600">
                            {{ $b->shift->starts_at->translatedFormat('D d M Y H:i') }} – {{ $b->shift->ends_at->format('H:i') }}
                            • reste {{ $remaining }} / {{ $cap }}
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <form action="{{ route('approvals.approve', $b) }}" method="POST">
                            @csrf
                            <button class="w-full sm:w-auto px-3 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">Approuver</button>
                        </form>
                        <form action="{{ route('approvals.reject', $b) }}" method="POST">
                            @csrf
                            <button class="w-full sm:w-auto px-3 py-2 rounded-md border border-red-300 text-red-700 hover:bg-red-50">Rejeter</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-gray-500">Aucune demande.</div>
        @endforelse
    </div>
@endsection
