{{-- resources/views/planning/index.blade.php --}}
@section('title', $view === 'month' ? 'Planning mensuel' : 'Planning hebdomadaire')

<x-app-layout>
    <div class="py-4 sm:py-6">
        <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">

            <x-flash />

            {{-- Toolbar --}}
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-4">
                <div>
                    <h1 class="text-xl font-bold">
                        {{ $view === 'month' ? 'Planning — Vue mois' : 'Planning — Vue semaine' }}
                    </h1>
                    <p class="text-sm text-gray-500">
                        @if ($view === 'month')
                            {{ $month->translatedFormat('F Y') }}
                        @else
                            Du {{ $start->translatedFormat('d M') }} au {{ $end->translatedFormat('d M Y') }}
                        @endif
                    </p>
                </div>

                @php
                    if ($view === 'month') {
                        $prevStart = $month->copy()->subMonth()->startOfMonth()->toDateString();
                        $nextStart = $month->copy()->addMonth()->startOfMonth()->toDateString();
                    } else {
                        $prevStart = $start->copy()->subWeek()->toDateString();
                        $nextStart = $start->copy()->addWeek()->toDateString();
                    }
                @endphp

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('planning', ['view' => $view, 'start' => $prevStart]) }}"
                       class="px-3 py-2 rounded-md border hover:bg-gray-50">← Précédent</a>

                    <a href="{{ route('planning', ['view' => $view, 'start' => $nextStart]) }}"
                       class="px-3 py-2 rounded-md border hover:bg-gray-50">Suivant →</a>

                    @if ($view === 'month')
                        <a href="{{ route('planning', ['view' => 'week', 'start' => $month->copy()->startOfMonth()->toDateString()]) }}"
                           class="px-3 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">
                            Vue semaine
                        </a>
                    @else
                        <a href="{{ route('planning', ['view' => 'month', 'start' => $start->toDateString()]) }}"
                           class="px-3 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">
                            Vue mois
                        </a>
                    @endif

                    @hasrole('Manager|Admin')
                        <a href="{{ route('shifts.create') }}"
                           class="ml-0 sm:ml-2 inline-flex items-center px-4 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">
                            + Créer un shift
                        </a>
                    @endhasrole
                </div>
            </div>

            @role('Employe')
                <div class="mb-4 rounded-md border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-800">
                    Pour pointer, saisis le <strong>PIN du jour</strong> affiché à l’entrée du rayon.
                </div>
            @endrole

            {{-- === VUE SEMAINE === --}}
            @if ($view === 'week')

                {{-- 📱 Mobile : LISTE par jour --}}
                <div class="sm:hidden space-y-2">
                    @foreach (range(0, 6) as $i)
                        @php
                            $day = $start->copy()->addDays($i);
                            $dayShifts = $shifts->filter(fn($s) => $s->starts_at->isSameDay($day));
                        @endphp

                        <div class="bg-white rounded-lg border p-3">
                            <div class="font-semibold text-emerald-700 mb-2">
                                {{ $day->isoFormat('ddd D') }}
                            </div>

                            @forelse ($dayShifts as $s)
                                @php
                                    $cap = max(1, (int) ($s->capacity ?? 1));
                                    $approvedUsers = $s->bookings->where('status', 1)->pluck('user.name')->filter()->values();
                                    $approvedCount = $approvedUsers->count();
                                    $remaining = max(0, $cap - $approvedCount);
                                    $mineApproved = optional($s->bookings->firstWhere('user_id', auth()->id()))?->status === 1;
                                @endphp

                                <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-emerald-900 mb-2">
                                    <div class="font-medium">
                                        {{ $s->role }} <span class="text-emerald-800/70">({{ $s->site?->name }})</span>
                                    </div>
                                    <div class="mt-0.5 text-sm">
                                        {{ $s->starts_at->format('H:i') }}–{{ $s->ends_at->format('H:i') }}
                                        • cap. {{ $s->capacity }}
                                    </div>
                                    <div class="mt-1 text-sm">
                                        @if($approvedCount > 0)
                                            Attribué : <span class="font-medium">{{ $approvedUsers->join(', ') }}</span>
                                        @else
                                            <span class="text-emerald-800/80">Non attribué</span>
                                        @endif
                                        <div class="text-emerald-800/70 text-xs">Places restantes : {{ $remaining }}</div>
                                    </div>
                                    <div class="mt-1 text-xs text-emerald-700/80">• {{ $s->status }}</div>

                                    @if($mineApproved)
                                        <div class="mt-3 space-y-2">
                                            <form action="{{ route('attendance.in', $s) }}" method="POST" class="space-y-1">
                                                @csrf
                                                <input name="pin" placeholder="PIN du jour" maxlength="6"
                                                       class="w-full rounded border border-emerald-300 bg-white px-2 py-1.5 text-sm"
                                                       inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" required>
                                                <button class="w-full px-3 py-2 rounded bg-emerald-600 text-white text-sm hover:bg-emerald-700">
                                                    Démarrer
                                                </button>
                                            </form>
                                            <form action="{{ route('attendance.out', $s) }}" method="POST" class="space-y-1">
                                                @csrf
                                                <input name="pin" placeholder="PIN du jour" maxlength="6"
                                                       class="w-full rounded border border-emerald-300 bg-white px-2 py-1.5 text-sm"
                                                       inputmode="numeric" pattern="[0-9]*" required>
                                                <button class="w-full px-3 py-2 rounded bg-red-600 text-white text-sm hover:bg-red-700">
                                                    Terminer
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="text-xs text-gray-400">—</div>
                            @endforelse
                        </div>
                    @endforeach
                </div>

                {{-- 💻 ≥ sm : GRILLE 7 colonnes --}}
                <div class="hidden sm:grid grid-cols-7 gap-2 text-center">
                    @foreach (range(0, 6) as $i)
                        @php
                            $day = $start->copy()->addDays($i);
                            $dayShifts = $shifts->filter(fn($s) => $s->starts_at->isSameDay($day));
                        @endphp

                        <div class="bg-white rounded-lg border p-3 flex flex-col min-h-[150px]">
                            <div class="font-semibold text-emerald-700 mb-2">
                                {{ $day->translatedFormat('D d') }}
                            </div>

                            @forelse ($dayShifts as $s)
                                @php
                                    $cap = max(1, (int) ($s->capacity ?? 1));
                                    $approvedUsers = $s->bookings->where('status', 1)->pluck('user.name')->filter()->values();
                                    $approvedCount = $approvedUsers->count();
                                    $remaining = max(0, $cap - $approvedCount);
                                    $mineApproved = optional($s->bookings->firstWhere('user_id', auth()->id()))?->status === 1;
                                @endphp

                                <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-emerald-900 mb-2 text-left">
                                    <div class="font-medium">
                                        {{ $s->role }} <span class="text-emerald-800/70">({{ $s->site?->name }})</span>
                                    </div>
                                    <div class="mt-0.5 text-sm">
                                        {{ $s->starts_at->format('H:i') }}–{{ $s->ends_at->format('H:i') }}
                                        • cap. {{ $s->capacity }}
                                    </div>
                                    <div class="mt-1 text-sm">
        @if($approvedUsers->count())
                                            Attribué : <span class="font-medium">{{ $approvedUsers->join(', ') }}</span>
        @else
                                            <span class="text-emerald-800/80">Non attribué</span>
        @endif
                                        <div class="text-emerald-800/70 text-xs">Places restantes : {{ $remaining }}</div>
                                    </div>
                                    <div class="mt-1 text-xs text-emerald-700/80">• {{ $s->status }}</div>

                                    @if($mineApproved)
                                        <div class="mt-3 space-y-2">
                                            <form action="{{ route('attendance.in', $s) }}" method="POST" class="space-y-1">
                                                @csrf
                                                <input name="pin" placeholder="PIN du jour" maxlength="6"
                                                       class="w-full rounded border border-emerald-300 bg-white px-2 py-1.5 text-sm"
                                                       inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" required>
                                                <button class="w-full px-3 py-2 rounded bg-emerald-600 text-white text-sm hover:bg-emerald-700">
                                                    Démarrer
                                                </button>
                                            </form>
                                            <form action="{{ route('attendance.out', $s) }}" method="POST" class="space-y-1">
                                                @csrf
                                                <input name="pin" placeholder="PIN du jour" maxlength="6"
                                                       class="w-full rounded border border-emerald-300 bg-white px-2 py-1.5 text-sm"
                                                       inputmode="numeric" pattern="[0-9]*" required>
                                                <button class="w-full px-3 py-2 rounded bg-red-600 text-white text-sm hover:bg-red-700">
                                                    Terminer
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="text-xs text-gray-400">—</div>
                            @endforelse
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- === VUE MOIS === --}}
            @if ($view === 'month')
                @php
                    $days = [];
                    $cursor = $rangeStart->copy();
                    while ($cursor->lte($rangeEnd)) { $days[] = $cursor->copy(); $cursor->addDay(); }
                @endphp

                {{-- Entêtes (≥ sm) --}}
                <div class="hidden sm:grid grid-cols-7 gap-2 mb-1">
                    @foreach (['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'] as $label)
                        <div class="text-center text-xs font-semibold text-gray-500">{{ $label }}</div>
                    @endforeach
                </div>

                {{-- 📱 2 colonnes / ≥ sm : 7 colonnes --}}
                <div class="grid grid-cols-2 sm:grid-cols-7 gap-2">
                    @foreach ($days as $day)
                        @php
                            $inMonth = $day->isSameMonth($month);
                            $dayShifts = $shifts->filter(fn($s) => $s->starts_at->isSameDay($day));
                        @endphp
                        <div class="bg-white rounded-lg border p-2 min-h-[120px] {{ $inMonth ? '' : 'opacity-60' }}">
                            <div class="flex items-center justify-between mb-1">
                                <div class="text-sm font-medium {{ $inMonth ? 'text-emerald-700' : 'text-gray-500' }}">
                                    {{ $day->format('j') }}
                                </div>
                            </div>

                            <div class="space-y-1">
                                @forelse ($dayShifts as $s)
                                    @php
                                        $cap = max(1, (int) ($s->capacity ?? 1));
                                        $approved = $s->bookings->where('status', 1)->count();
                                        $remaining = max(0, $cap - $approved);
                                        $names = $s->bookings->where('status', 1)->pluck('user.name')->filter()->join(', ');
                                        $mineApproved = optional($s->bookings->firstWhere('user_id', auth()->id()))?->status === 1;
                                    @endphp
                                    <div class="rounded border border-emerald-200 bg-emerald-50 p-1.5 text-[12px]">
                                        <div class="font-medium">{{ $s->role }}</div>
                                        <div class="text-emerald-900/80">
                                            {{ $s->starts_at->format('H:i') }}–{{ $s->ends_at->format('H:i') }} • reste {{ $remaining }}
                                        </div>
                                        @if($names)
                                            <div class="text-emerald-900/90">→ {{ $names }}</div>
                                        @endif

                                        @if($mineApproved)
                                            <div class="mt-2 space-y-1">
                                                <form action="{{ route('attendance.in', $s) }}" method="POST" class="space-y-1">
                                                    @csrf
                                                    <input name="pin" placeholder="PIN" maxlength="6"
                                                           class="w-full rounded border border-emerald-300 bg-white px-1.5 py-1 text-[12px]"
                                                           inputmode="numeric" pattern="[0-9]*" required>
                                                    <button class="w-full px-2.5 py-1.5 rounded bg-emerald-600 text-white text-[12px] hover:bg-emerald-700">
                                                        In
                                                    </button>
                                                </form>
                                                <form action="{{ route('attendance.out', $s) }}" method="POST" class="space-y-1">
                                                    @csrf
                                                    <input name="pin" placeholder="PIN" maxlength="6"
                                                           class="w-full rounded border border-emerald-300 bg-white px-1.5 py-1 text-[12px]"
                                                           inputmode="numeric" pattern="[0-9]*" required>
                                                    <button class="w-full px-2.5 py-1.5 rounded bg-red-600 text-white text-[12px] hover:bg-red-700">
                                                        Out
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    {{-- rien --}}
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>

