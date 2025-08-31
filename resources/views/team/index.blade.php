{{-- resources/views/team/index.blade.php --}}
@section('title', 'Équipe')

<x-app-layout>
    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Toolbar --}}
            <div class="bg-white border rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-bold">Équipe</h1>
                    <p class="text-sm text-gray-600">
                        @if($view==='month')
                            Période : {{ $month->translatedFormat('F Y') }}
                        @else
                            Période : du {{ $start->translatedFormat('d M') }} au {{ $end->translatedFormat('d M Y') }}
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('team', ['view'=>$view, 'start'=>$prevStart]) }}"
                       class="px-3 py-2 rounded-md border hover:bg-gray-50">← Précédent</a>
                    <a href="{{ route('team', ['view'=>$view, 'start'=>$nextStart]) }}"
                       class="px-3 py-2 rounded-md border hover:bg-gray-50">Suivant →</a>

                    @if($view==='month')
                        <a href="{{ route('team', ['view'=>'week', 'start'=>$month->startOfMonth()->toDateString()]) }}"
                           class="px-3 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Vue semaine</a>
                    @else
                        <a href="{{ route('team', ['view'=>'month', 'start'=>$start->toDateString()]) }}"
                           class="px-3 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Vue mois</a>
                    @endif
                </div>
            </div>

            {{-- Messages flash --}}
            @if(session('success'))
                <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-md px-3 py-2">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 text-red-700 border border-red-200 rounded-md px-3 py-2">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Tableau --}}
            <div class="bg-white border rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="text-left px-4 py-3">Utilisateur</th>
                                <th class="text-left px-4 py-3">Email</th>
                                <th class="text-left px-4 py-3">Rôle</th>
                                <th class="text-right px-4 py-3">Heures (approuvées)</th>
                                <th class="text-right px-4 py-3">Shifts pris</th>
                                <th class="text-right px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $u)
                                <tr class="border-t">
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $u->name }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $u->email }}</td>
                                    <td class="px-4 py-3">
                                        @php
                                            $role = $u->role_name;
                                            $cls = match($role) {
                                                'Admin'    => 'bg-purple-100 text-purple-700 border-purple-200',
                                                'Manager'  => 'bg-amber-100 text-amber-700 border-amber-200',
                                                'Employe'  => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                                'Etudiant' => 'bg-blue-100 text-blue-700 border-blue-200',
                                                'Flexijob' => 'bg-pink-100 text-pink-700 border-pink-200',
                                                default    => 'bg-gray-100 text-gray-700 border-gray-200',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-xs {{ $cls }}">
                                            {{ $role }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right tabular-nums">{{ number_format($u->stat_hours, 1, ',', ' ') }} h</td>
                                    <td class="px-4 py-3 text-right tabular-nums">{{ $u->stat_count }}</td>
                                    <td class="px-4 py-3">
                                        @hasrole('Manager|Admin')
                                            <form action="{{ route('team.setRole', $u) }}" method="POST" class="flex items-center gap-2 justify-end">
                                                @csrf
                                                <select name="role" class="rounded-md border-gray-300 text-sm">
                                                    @foreach (['Admin','Manager','Employe','Etudiant','Flexijob'] as $r)
                                                        <option value="{{ $r }}" @selected($u->role_name === $r)>{{ $r }}</option>
                                                    @endforeach
                                                </select>
                                                <button class="px-3 py-1.5 rounded-md bg-gray-900 text-white hover:bg-gray-800 text-sm">
                                                    Mettre à jour
                                                </button>
                                            </form>
                                        @endhasrole
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucun utilisateur.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
