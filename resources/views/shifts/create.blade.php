{{-- resources/views/shifts/create.blade.php --}}
@section('title', 'Créer un shift')

<x-app-layout>
    <div class="max-w-3xl mx-auto">
        <x-flash />

        <div class="bg-white border rounded-lg p-4 sm:p-6">
            <h1 class="text-xl font-semibold mb-4">Créer un shift</h1>

            <form action="{{ route('shifts.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">Site</label>
                    <select name="site_id"
                            class="w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                            required>
                        <option value="" disabled selected>— choisir —</option>
                        @foreach($sites as $site)
                            <option value="{{ $site->id }}" @selected(old('site_id')==$site->id)>{{ $site->name }}</option>
                        @endforeach
                    </select>
                    @error('site_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Rôle</label>
                    <input type="text" name="role" value="{{ old('role') }}"
                           class="w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                    @error('role') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Début</label>
                        <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}"
                               class="w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                        @error('starts_at') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Fin</label>
                        <input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}"
                               class="w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                        @error('ends_at') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Capacité</label>
                        <input type="number" name="capacity" value="{{ old('capacity', 1) }}" min="1"
                               class="w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                        @error('capacity') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Statut</label>
                        <select name="status" class="w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500" required>
                            <option value="draft"      @selected(old('status')==='draft')>Brouillon</option>
                            <option value="published"  @selected(old('status','published')==='published')>Publié</option>
                        </select>
                        @error('status') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <a href="{{ route('planning') }}" class="px-4 py-2 rounded-md border border-gray-300 text-center">Annuler</a>
                    <button class="px-4 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700 text-center">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

