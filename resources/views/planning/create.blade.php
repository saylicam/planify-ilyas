{{-- resources/views/planning/create.blade.php --}}
@section('title', 'Créer un shift')

<x-app-layout>
    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border rounded-lg p-6">
                <h1 class="text-lg font-semibold mb-4">Créer un shift</h1>

                <form method="POST" action="{{ route('shifts.store') }}" class="space-y-4">
                    @csrf

                    {{-- Rayon --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Rayon</label>
                        <select name="site_id" class="w-full rounded border-gray-300">
                            @foreach($sites as $site)
                                <option value="{{ $site->id }}">{{ $site->name }}</option>
                            @endforeach
                        </select>
                        @error('site_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Poste / rôle --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Poste</label>
                        <input type="text" name="role" class="w-full rounded border-gray-300" value="{{ old('role') }}" />
                        @error('role') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Début / Fin --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Début</label>
                            <input type="datetime-local" name="starts_at" class="w-full rounded border-gray-300" />
                            @error('starts_at') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Fin</label>
                            <input type="datetime-local" name="ends_at" class="w-full rounded border-gray-300" />
                            @error('ends_at') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Capacité + Statut --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Capacité</label>
                            <input type="number" name="capacity" min="1" value="1" class="w-full rounded border-gray-300" />
                            @error('capacity') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Statut</label>
                            <select name="status" class="w-full rounded border-gray-300">
                                <option value="draft">Brouillon</option>
                                <option value="published" selected>Publié</option>
                            </select>
                            @error('status') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Boutons --}}
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('planning') }}" class="px-4 py-2 rounded border border-gray-300">Annuler</a>
                        <button class="px-4 py-2 rounded bg-emerald-600 text-white hover:bg-emerald-700">Créer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
