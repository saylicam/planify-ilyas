{{-- resources/views/reports/index.blade.php --}}
@section('title','Rapports')

<x-app-layout>
    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Toolbar --}}
            <div class="bg-white border rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-bold">Rapports</h1>
                    <p class="text-sm text-gray-600">
                        @if($view==='month')
                            Période : {{ $month->translatedFormat('F Y') }}
                        @else
                            Période : du {{ $start->translatedFormat('d M') }} au {{ $end->translatedFormat('d M Y') }}
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('reports', ['view'=>$view, 'start'=>$prevStart]) }}" class="px-3 py-2 rounded-md border hover:bg-gray-50">← Précédent</a>
                    <a href="{{ route('reports', ['view'=>$view, 'start'=>$nextStart]) }}" class="px-3 py-2 rounded-md border hover:bg-gray-50">Suivant →</a>

                    @if($view==='month')
                        <a href="{{ route('reports', ['view'=>'week', 'start'=>$month->startOfMonth()->toDateString()]) }}" class="px-3 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Vue semaine</a>
                    @else
                        <a href="{{ route('reports', ['view'=>'month', 'start'=>$start->toDateString()]) }}" class="px-3 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Vue mois</a>
                    @endif
                </div>
            </div>

            {{-- KPIs (occupation globale pour tous) --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg border p-4">
                    <div class="text-sm text-gray-500">Occupation globale</div>
                    <div class="mt-1 text-2xl font-semibold text-indigo-700">{{ $occupancy_percent }}%</div>
                    <div class="text-xs text-gray-500 mt-1">{{ $takenSlots }} / {{ $totalSlots }} places</div>
                </div>
                <div class="bg-white rounded-lg border p-4">
                    <div class="text-sm text-gray-500">Places prises</div>
                    <div class="mt-1 text-2xl font-semibold text-indigo-700">{{ $takenSlots }}</div>
                </div>
                <div class="bg-white rounded-lg border p-4">
                    <div class="text-sm text-gray-500">Places restantes</div>
                    <div class="mt-1 text-2xl font-semibold text-indigo-700">{{ max(0, $totalSlots - $takenSlots) }}</div>
                </div>
            </div>

            {{-- Charts --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                {{-- Barres --}}
                <div class="bg-white rounded-lg border p-4">
                    <div class="flex items-center justify-between">
                        <div class="font-semibold">{{ $barTitle }}</div>
                        @if($barNote)<div class="text-xs text-gray-500">{{ $barNote }}</div>@endif
                    </div>
                    <div class="mt-3 h-64">
                        <canvas id="chartUsers" class="w-full h-full"></canvas>
                    </div>
                </div>

                {{-- Donut occupation (global) --}}
                <div class="bg-white rounded-lg border p-4">
                    <div class="font-semibold">Taux d’occupation</div>
                    <div class="mt-3 h-64">
                        <canvas id="chartOcc" class="w-full h-full"></canvas>
                    </div>
                </div>

                {{-- Répartition (mes heures si Employé / globale si Manager/Admin) --}}
                <div class="bg-white rounded-lg border p-4">
                    <div class="flex items-center justify-between">
                        <div class="font-semibold">
                            @if($isManager)
                                Répartition (globale)
                            @else
                                Répartition de mes heures
                            @endif
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <a href="#" x-data @click.prevent="document.getElementById('distMode').value='site'; window.renderDist();" class="px-2 py-1 rounded border hover:bg-gray-50">Par rayon</a>
                            <a href="#" x-data @click.prevent="document.getElementById('distMode').value='role'; window.renderDist();" class="px-2 py-1 rounded border hover:bg-gray-50">Par rôle</a>
                        </div>
                    </div>
                    <input type="hidden" id="distMode" value="site">
                    <div class="mt-3 h-64">
                        <canvas id="chartDist" class="w-full h-full"></canvas>
                    </div>
                </div>
            </div>

            {{-- Table : si Manager/Admin, détail top users ; si Employé, détail perso --}}
            <div class="bg-white rounded-lg border p-4">
                <div class="font-semibold mb-2">
                    @if($isManager) Détail heures par utilisateur @else Mes heures (détail) @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500">
                                <th class="py-2 pr-4">@if($isManager) Utilisateur @else Libellé @endif</th>
                                <th class="py-2">Heures (approuvées)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($hoursPerUser_labels as $i => $name)
                                <tr class="border-t">
                                    <td class="py-2 pr-4">{{ $name }}</td>
                                    <td class="py-2 font-medium">{{ number_format($hoursPerUser_data[$i] ?? 0, 1, ',', ' ') }} h</td>
                                </tr>
                            @empty
                                <tr><td class="py-3 text-gray-500" colspan="2">Aucune donnée pour cette période.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- Chart.js (CDN) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        // Données
        const hoursPerUserLabels = @json($hoursPerUser_labels);
        const hoursPerUserData   = @json($hoursPerUser_data);

        const occLabels = @json($occupancy_labels);
        const occData   = @json($occupancy_data);

        const bySiteLabels = @json($bySite_labels);
        const bySiteData   = @json($bySite_data);
        const byRoleLabels = @json($byRole_labels);
        const byRoleData   = @json($byRole_data);

        // Palette contrastée
        const colors = {
            teal600:'#0d9488', indigo600:'#4f46e5', slate200:'#e5e7eb',
            sky500:'#0ea5e9', amber500:'#f59e0b', rose500:'#f43f5e',
            violet500:'#8b5cf6', emerald500:'#10b981'
        };

        function gradientVertical(ctx, from, to) {
            const g = ctx.createLinearGradient(0,0,0,ctx.canvas.height);
            g.addColorStop(0, from); g.addColorStop(1, to);
            return g;
        }

        const common = {
            responsive:true, maintainAspectRatio:false,
            animation:{ duration:800, easing:'easeOutQuart' },
            plugins:{ legend:{ position:'bottom' } },
            scales:{
                x:{ grid:{ color:'rgba(148,163,184,0.15)' } },
                y:{ grid:{ color:'rgba(148,163,184,0.15)' } }
            }
        };

        // Barres
        (() => {
            const ctx = document.getElementById('chartUsers').getContext('2d');
            new Chart(ctx, {
                type:'bar',
                data:{
                    labels:hoursPerUserLabels,
                    datasets:[{
                        label:'Heures',
                        data:hoursPerUserData,
                        backgroundColor: gradientVertical(ctx, colors.teal600, colors.indigo600),
                        borderRadius:8
                    }]
                },
                options:{ ...common, scales:{ ...common.scales, y:{ ...common.scales.y, beginAtZero:true, ticks:{ callback:v=>v+' h' } } } }
            });
        })();

        // Donut (occupation globale)
        new Chart(document.getElementById('chartOcc'), {
            type:'doughnut',
            data:{ labels:occLabels, datasets:[{ data:occData, backgroundColor:[colors.teal600, colors.slate200], borderWidth:0 }] },
            options:{ ...common, cutout:'62%' }
        });

        // Pie (mes heures si employé, globales si manager/admin)
        let distChart;
        const piePalette = [colors.indigo600, colors.sky500, colors.amber500, colors.rose500, colors.violet500, colors.teal600, colors.emerald500];
        window.renderDist = function () {
            const mode = document.getElementById('distMode').value;
            const labels = (mode === 'role') ? @json($byRole_labels) : @json($bySite_labels);
            const data   = (mode === 'role') ? @json($byRole_data)   : @json($bySite_data);

            if (distChart) distChart.destroy();
            const ctx = document.getElementById('chartDist').getContext('2d');
            distChart = new Chart(ctx, {
                type:'pie',
                data:{ labels, datasets:[{ data, backgroundColor: labels.map((_,i)=> piePalette[i % piePalette.length]), borderWidth:0 }] },
                options:{ ...common }
            });
        };
        window.renderDist();
    </script>
</x-app-layout>
