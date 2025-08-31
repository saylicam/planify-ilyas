@extends('layouts.app')

@section('title', 'Paramètres')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    {{-- Flash --}}
    @if(session('success'))
        <div class="p-3 rounded-xl bg-emerald-50 text-emerald-900 border border-emerald-200">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-3 rounded-xl bg-red-50 text-red-800 border border-red-200">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="p-3 rounded-xl bg-red-50 text-red-700 border border-red-200">
            <div class="font-semibold mb-1">Veuillez corriger :</div>
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    {{-- Titre --}}
    <header class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Paramètres</h1>
            <p class="text-sm text-gray-500">Gérez votre profil, vos préférences et la sécurité du compte.</p>
        </div>
    </header>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- COL GAUCHE : Carte profil + avatar --}}
        <section class="xl:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-4">
                    <img id="avatarPreview"
                         src="{{ auth()->user()->avatar_url }}"
                         alt="Avatar"
                         class="h-16 w-16 rounded-xl object-cover ring-1 ring-gray-200">
                    <div class="min-w-0">
                        <div class="font-semibold truncate">{{ auth()->user()->name }}</div>
                        <div class="text-sm text-gray-500 truncate">{{ auth()->user()->email }}</div>
                        <div class="text-xs text-gray-500 mt-1">
                            Rôles : <span class="font-medium">{{ auth()->user()->getRoleNames()->implode(', ') ?: '—' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Upload avatar --}}
                <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="mt-6 space-y-3">
                    @csrf
                    <label class="block text-sm font-medium">Photo de profil</label>
                    <input id="avatarInput" type="file" name="avatar" accept="image/*"
                           class="block w-full text-sm file:mr-4 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-gray-900 file:text-white hover:file:bg-black/90">
                    @error('avatar') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                    <div class="flex items-center gap-2">
                        <button class="px-3 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">
                            Mettre à jour
                        </button>
                        @if(auth()->user()->avatar_path)
                            <form method="POST" action="{{ route('profile.avatar.delete') }}">
                                @csrf @method('DELETE')
                                <button class="px-3 py-2 rounded-lg bg-gray-200 text-gray-800 hover:bg-gray-300">
                                    Supprimer
                                </button>
                            </form>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500">PNG/JPG jusqu’à 2 Mo • Prévisualisation instantanée.</p>
                </form>
            </div>
        </section>

        {{-- COL DROITE : Infos / Notifs / Sécurité / Danger --}}
        <section class="xl:col-span-2 space-y-6">

            {{-- Infos de profil --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-semibold">Informations du profil</h2>
                </div>

                <form class="grid md:grid-cols-2 gap-4" method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1">Nom</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                        @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                        @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Langue</label>
                        @php $locales = ['fr'=>'Français','en'=>'English','nl'=>'Nederlands']; @endphp
                        <select name="locale"
                                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                            @foreach($locales as $key => $label)
                                <option value="{{ $key }}" @selected(old('locale', auth()->user()->locale ?? 'fr') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('locale') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Fuseau horaire</label>
                        @php $tzs = ['Europe/Brussels','Europe/Paris','UTC']; @endphp
                        <select name="timezone"
                                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                            @foreach($tzs as $tz)
                                <option value="{{ $tz }}" @selected(old('timezone', auth()->user()->timezone ?? 'Europe/Brussels') === $tz)>{{ $tz }}</option>
                            @endforeach
                        </select>
                        @error('timezone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <button class="px-4 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>

            {{-- Notifications --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-semibold mb-4">Notifications</h2>

                <form method="POST" action="{{ route('profile.notifications') }}" class="space-y-4">
                    @csrf

                    {{-- Switch In-app --}}
                    <label class="flex items-center justify-between p-4 rounded-xl border hover:bg-gray-50 transition">
                        <div class="text-sm">
                            <div class="font-medium">Dans l’application</div>
                            <div class="text-gray-500">Badge/cloche en haut à droite.</div>
                        </div>
                        <input type="checkbox" name="notify_inapp" value="1" @checked(auth()->user()->notify_inapp)
                               class="sr-only peer">
                        <div class="w-11 h-6 rounded-full bg-gray-300 peer-checked:bg-emerald-600 relative transition">
                            <div class="absolute top-0.5 left-0.5 h-5 w-5 bg-white rounded-full shadow
                                        peer-checked:translate-x-5 transition"></div>
                        </div>
                    </label>

                    {{-- Switch Email --}}
                    <label class="flex items-center justify-between p-4 rounded-xl border hover:bg-gray-50 transition">
                        <div class="text-sm">
                            <div class="font-medium">Par email</div>
                            <div class="text-gray-500">Nécessite un mailer configuré (.env).</div>
                        </div>
                        <input type="checkbox" name="notify_mail" value="1" @checked(auth()->user()->notify_mail)
                               class="sr-only peer">
                        <div class="w-11 h-6 rounded-full bg-gray-300 peer-checked:bg-emerald-600 relative transition">
                            <div class="absolute top-0.5 left-0.5 h-5 w-5 bg-white rounded-full shadow
                                        peer-checked:translate-x-5 transition"></div>
                        </div>
                    </label>

                    <div>
                        <button class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">
                            Mettre à jour
                        </button>
                    </div>
                    <p class="text-xs text-gray-500">Astuce : en local, utilise Mailpit (host 127.0.0.1, port 1025).</p>
                </form>
            </div>

            {{-- Sécurité : mot de passe --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-semibold mb-4">Sécurité</h2>

                <form method="POST" action="{{ route('profile.password') }}" class="grid md:grid-cols-3 gap-3">
                    @csrf
                    <div>
                        <label class="sr-only">Mot de passe actuel</label>
                        <input type="password" name="current_password" placeholder="Mot de passe actuel"
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                        @error('current_password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="sr-only">Nouveau mot de passe</label>
                        <input type="password" name="password" placeholder="Nouveau mot de passe"
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                        @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="sr-only">Confirmer</label>
                        <input type="password" name="password_confirmation" placeholder="Confirmer"
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                    </div>
                    <div class="md:col-span-3">
                        <button class="px-4 py-2 rounded-lg bg-gray-200 text-gray-800 hover:bg-gray-300">
                            Changer le mot de passe
                        </button>
                    </div>
                </form>
            </div>

            {{-- Danger zone --}}
            <div class="bg-white rounded-2xl shadow-sm border border-red-200 p-6">
                <h2 class="text-base font-semibold text-red-700 mb-2">Zone de danger</h2>
                <p class="text-sm text-gray-600 mb-3">La suppression est définitive et irréversible.</p>
                <form method="POST" action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm('Supprimer définitivement votre compte ?')"
                      class="flex items-center gap-2">
                    @csrf @method('DELETE')
                    <input type="text" name="confirm" placeholder='Tapez "DELETE" pour confirmer'
                           class="flex-1 border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-200">
                    <button class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                        Supprimer le compte
                    </button>
                </form>
            </div>

        </section>
    </div>
</div>

{{-- JS : prévisu avatar --}}
<script>
document.getElementById('avatarInput')?.addEventListener('change', function (e) {
    const file = e.target.files?.[0];
    if (!file) return;
    const url = URL.createObjectURL(file);
    const img = document.getElementById('avatarPreview');
    if (img) img.src = url;
});
</script>
@endsection
