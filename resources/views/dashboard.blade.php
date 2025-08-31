{{-- resources/views/dashboard.blade.php --}}
@section('title','Tableau de bord')

<x-app-layout>
    <div class="space-y-6">

        {{-- === Outils manager : bouton + MODALE PIN === --}}
        @hasanyrole('Manager|Admin')
            @php
                // Si $pins n'est pas passé par le contrôleur, on le fabrique à la volée
                $pins = $pins ?? \App\Models\Site::orderBy('name')->get()->map(fn($s) => [
                    'id'   => $s->id,
                    'name' => $s->name,
                    'pin'  => $s->pinToday(),
                ]);
            @endphp

            <div x-data="{ openPin:false, q:'', copiedId:null }" class="flex items-center justify-end">
                <button type="button"
                        class="inline-flex items-center gap-2 rounded-md border px-3 py-2 text-sm hover:bg-gray-50"
                        @click="openPin = true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.5 6A1.5 1.5 0 014 4.5h12A1.5 1.5 0 0117.5 6v7A1.5 1.5 0 0116 14.5H4A1.5 1.5 0 012.5 13V6z"/>
                        <path d="M5 16a1 1 0 100 2h10a1 1 0 100-2H5z"/>
                    </svg>
                    Outils manager
                </button>

                {{-- Backdrop --}}
                <div x-show="openPin" x-transition.opacity class="fixed inset-0 bg-black/40 z-40"></div>

                {{-- MODALE --}}
                <div x-show="openPin" x-transition
                     class="fixed inset-0 z-50 flex items-start justify-center p-4 sm:p-8">
                    <div class="w-full max-w-5xl rounded-xl bg-white shadow-xl">
                        {{-- Header --}}
                        <div class="flex items-center justify-between border-b px-5 py-4">
                            <div>
                                <h3 class="text-lg font-semibold">PIN du jour par site</h3>
                                <p class="text-xs text-gray-500">
                                    Ces codes expirent à minuit (timezone appli : {{ config('app.timezone') }}).
                                </p>
                            </div>
                            <button class="rounded-md p-2 hover:bg-gray-100" @click="openPin=false" aria-label="Fermer">✕</button>
                        </div>

                        {{-- Barre de recherche --}}
                        <div class="px-5 pt-4">
                            <input x-model="q" type="search" placeholder="Rechercher un site…"
                                   class="w-full sm:w-80 rounded-md border px-3 py-2 text-sm"
                                   aria-label="Rechercher un site">
                        </div>

                        {{-- Grille --}}
                        <div class="px-5 py-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-h-[70vh] overflow-auto">
                            @foreach ($pins as $row)
                                @php $nameJs = \Illuminate\Support\Js::from($row['name']); @endphp
                                <div x-show="q==='' || {{ $nameJs }}.toLowerCase().includes(q.toLowerCase())"
                                     class="rounded-xl border p-4">
                                    <div class="text-xs text-gray-500">Site #{{ $row['id'] }}</div>
                                    <div class="font-semibold">{{ $row['name'] }}</div>

                                    <div class="mt-2 flex items-center justify-between">
                                        <div class="text-2xl font-mono tracking-widest select-all">
                                            {{ $row['pin'] }}
                                        </div>
                                        <button type="button"
                                                class="ml-3 rounded-md border px-2.5 py-1.5 text-xs hover:bg-gray-50"
                                                @click="navigator.clipboard.writeText('{{ $row['pin'] }}'); copiedId={{ $row['id'] }}; setTimeout(()=>copiedId=null,1500);">
                                            <span x-show="copiedId !== {{ $row['id'] }}">Copier</span>
                                            <span x-show="copiedId === {{ $row['id'] }}" class="text-emerald-700">Copié ✓</span>
                                        </button>
                                    </div>

                                    <div class="mt-1 text-[11px] text-gray-500">
                                        Valable aujourd’hui ({{ now()->format('d/m/Y') }})
                                    </div>
                                </div>
                            @endforeach

                            @if($pins->isEmpty())
                                <div class="col-span-full text-sm text-gray-500">Aucun site trouvé.</div>
                            @endif
                        </div>

                        {{-- Footer --}}
                        <div class="flex items-center justify-end gap-2 border-t px-5 py-3">
                            <button class="rounded-md px-3 py-2 text-sm hover:bg-gray-50" @click="openPin=false">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
        @endhasanyrole

        {{-- KPIs --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg border p-4">
                <div class="text-sm text-gray-500">Mes heures approuvées (semaine)</div>
                <div class="mt-1 text-2xl font-semibold text-emerald-700">
                    {{ number_format($myApprovedHours, 1, ',', ' ') }} h
                </div>
            </div>
            <div class="bg-white rounded-lg border p-4">
                <div class="text-sm text-gray-500">Shifts ouverts</div>
                <div class="mt-1 text-2xl font-semibold text-emerald-700">
                    {{ $openShiftsCount }}
                </div>
            </div>
            <div class="bg-white rounded-lg border p-4">
                <div class="text-sm text-gray-500">Membres</div>
                <div class="mt-1 text-2xl font-semibold text-emerald-700">
                    {{ $membersCount }}
                </div>
            </div>
        </div>

        {{-- Bandeau calendrier + navigation --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-sm text-gray-500">Calendrier</div>
                <div class="font-medium">
                    @if($view==='month')
                        {{ $month->translatedFormat('F Y') }}
                    @else
                        Du {{ $weekStart->translatedFormat('d M') }} au {{ $weekEnd->translatedFormat('d M Y') }}
                    @endif
                </div>
            </div>

            @php
                if ($view === 'month') {
                    $prevStart = $month->copy()->subMonth()->startOfMonth()->toDateString();
                    $nextStart = $month->copy()->addMonth()->startOfMonth()->toDateString();
                } else {
                    $prevStart = $weekStart->copy()->subWeek()->toDateString();
                    $nextStart = $weekStart->copy()->addWeek()->toDateString();
                }
            @endphp

            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard', ['view'=>$view,'start'=>$prevStart]) }}"
                   class="px-3 py-2 rounded-md border hover:bg-gray-50">← Précédent</a>

                <a href="{{ route('dashboard', ['view'=>$view,'start'=>$nextStart]) }}"
                   class="px-3 py-2 rounded-md border hover:bg-gray-50">Suivant →</a>

                @if($view==='month')
                    <a href="{{ route('dashboard', ['view'=>'week','start'=>$month->startOfMonth()->toDateString()]) }}"
                       class="px-3 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">
                        Vue semaine
                    </a>
                @else
                    <a href="{{ route('dashboard', ['view'=>'month','start'=>$weekStart->toDateString()]) }}"
                       class="px-3 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">
                        Vue mois
                    </a>
                @endif
            </div>
        </div>

        {{-- ===== Calendrier semaine (compact) ===== --}}
        @if($view==='week')
            <div class="grid grid-cols-7 gap-2">
                @foreach ($weekDays as $day)
                    @php
                        $items = $calendarShifts->filter(fn($s) => $s->starts_at->isSameDay($day));
                    @endphp
                    <div class="bg-white rounded-lg border p-3 min-h-[140px]">
                        <div class="font-semibold text-emerald-700 mb-2">
                            {{ $day->translatedFormat('D d') }}
                        </div>
                        <div class="space-y-2 text-left">
                            @forelse ($items as $s)
                                @php
                                    $cap = max(1, (int) ($s->capacity ?? 1));
                                    $approved = $s->bookings->count();
                                    $remaining = max(0, $cap - $approved);
                                    $names = $s->bookings->pluck('user.name')->filter()->join(', ');
                                @endphp
                                <div class="rounded-md border border-emerald-200 bg-emerald-50 p-2 text-sm">
                                    <div class="font-medium">
                                        {{ $s->role }} <span class="text-emerald-900/70">({{ $s->site?->name }})</span>
                                    </div>
                                    <div class="text-xs text-emerald-900/80">
                                        {{ $s->starts_at->format('H:i') }}–{{ $s->ends_at->format('H:i') }}
                                        • cap. {{ $s->capacity }} • reste {{ $remaining }}
                                    </div>
                                    @if($names)
                                        <div class="text-xs mt-1">Attribué : <span class="font-medium">{{ $names }}</span></div>
                                    @endif
                                </div>
                            @empty
                                <div class="text-xs text-gray-400">—</div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- ===== Calendrier mois ===== --}}
        @if($view==='month')
            @php
                $days = [];
                $cursor = $rangeStart->copy();
                while ($cursor->lte($rangeEnd)) { $days[] = $cursor->copy(); $cursor->addDay(); }
            @endphp

            <div class="grid grid-cols-7 gap-2">
                @foreach (['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'] as $label)
                    <div class="text-center text-xs font-semibold text-gray-500">{{ $label }}</div>
                @endforeach

                @foreach ($days as $day)
                    @php
                        $inMonth = $day->isSameMonth($month);
                        $items = $calendarShifts->filter(fn($s) => $s->starts_at->isSameDay($day));
                    @endphp
                    <div class="bg-white rounded-lg border p-2 min-h-[130px] {{ $inMonth ? '' : 'opacity-60' }}">
                        <div class="flex items-center justify-between mb-1">
                            <div class="text-sm font-medium {{ $inMonth ? 'text-emerald-700' : 'text-gray-500' }}">
                                {{ $day->format('j') }}
                            </div>
                        </div>
                        <div class="space-y-1">
                            @forelse ($items as $s)
                                @php
                                    $cap = max(1, (int) ($s->capacity ?? 1));
                                    $approved = $s->bookings->count();
                                    $remaining = max(0, $cap - $approved);
                                    $names = $s->bookings->pluck('user.name')->filter()->join(', ');
                                @endphp
                                <div class="rounded border border-emerald-200 bg-emerald-50 p-1.5 text-[12px]">
                                    <div class="font-medium">{{ $s->role }}</div>
                                    <div class="text-emerald-900/80">
                                        {{ $s->starts_at->format('H:i') }}–{{ $s->ends_at->format('H:i') }}
                                        • reste {{ $remaining }}
                                    </div>
                                    @if($names)
                                        <div class="text-emerald-900/90">→ {{ $names }}</div>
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

        {{-- Deux colonnes : Mes prochains shifts / Shifts ouverts --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="bg-white rounded-lg border p-4">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-semibold">Mes prochains shifts</h2>
                    <a href="{{ route('planning') }}" class="text-sm text-emerald-700 hover:underline">Voir le planning</a>
                </div>
                <div class="space-y-2">
                    @forelse ($myNextShifts as $b)
                        @php $s = $b->shift; @endphp
                        <div class="rounded-md border p-3 text-sm">
                            <div class="font-medium">{{ $s->role }} <span class="text-gray-600">({{ $s->site?->name }})</span></div>
                            <div class="text-gray-600">
                                {{ $s->starts_at->translatedFormat('D d M Y H:i') }} – {{ $s->ends_at->format('H:i') }}
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500">Aucun shift à venir.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-lg border p-4">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-semibold">Shifts ouverts</h2>
                    <a href="{{ route('market.index') }}" class="text-sm text-emerald-700 hover:underline">Aller au marché</a>
                </div>
                <div class="space-y-2">
                    @forelse ($openShifts as $s)
                        @php
                            $cap = max(1, (int) ($s->capacity ?? 1));
                            $approved = $s->bookings->where('status', 1)->count();
                            $remaining = max(0, $cap - $approved);
                        @endphp
                        <div class="rounded-md border p-3 text-sm">
                            <div class="font-medium">{{ $s->role }} <span class="text-gray-600">({{ $s->site?->name }})</span></div>
                            <div class="text-gray-600">
                                {{ $s->starts_at->translatedFormat('D d M Y H:i') }} – {{ $s->ends_at->format('H:i') }}
                                • places restantes : <span class="font-medium">{{ $remaining }}</span>
                            </div>
                            @role('Employe')
                                <form action="{{ route('market.claim', $s) }}" method="POST" class="mt-2">
                                    @csrf
                                    <button class="px-3 py-1.5 rounded-md bg-emerald-600 text-white hover:bg-emerald-700 text-xs">
                                        Réclamer
                                    </button>
                                </form>
                            @endrole
                        </div>
                    @empty
                        <div class="text-sm text-gray-500">Aucun shift ouvert pour le moment.</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</x-app-layout>


