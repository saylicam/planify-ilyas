<x-app-layout>
    <div class="p-6 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Mes notifications</h1>
            <form method="POST" action="{{ route('notifications.markAllRead') }}">
                @csrf
                <button class="px-3 py-1 rounded bg-emerald-600 text-white">Tout marquer comme lu</button>
            </form>
        </div>

        <div>
            <h2 class="text-lg font-semibold mb-2">Non lues</h2>
            @forelse($unread as $n)
                <div class="bg-white rounded shadow p-4 mb-2">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-medium">
                                {{ $n->data['user_name'] ?? 'Employé' }}
                                s'est pointé ({{ $n->data['action'] }}) sur le shift #{{ $n->data['shift_id'] }}
                            </div>
                            <div class="text-sm text-gray-500">{{ $n->created_at->diffForHumans() }}</div>
                        </div>
                        <form method="POST" action="{{ route('notifications.markRead', $n->id) }}">
                            @csrf
                            <button class="px-3 py-1 rounded bg-gray-800 text-white">Marquer lu</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-gray-500">Aucune notification non lue.</div>
            @endforelse
        </div>

        <div>
            <h2 class="text-lg font-semibold mb-2">Toutes</h2>
            @forelse($all as $n)
                <div class="bg-white rounded p-3 border mb-2">
                    {{ $n->data['user_name'] ?? 'Employé' }}
                    ({{ $n->data['action'] }}) — shift #{{ $n->data['shift_id'] }}
                    <span class="text-xs text-gray-500">• {{ $n->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <div class="text-gray-500">Aucune notification.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
