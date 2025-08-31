@extends('layouts.app')

@section('title', 'Paramètres')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="p-3 rounded-lg bg-emerald-100 text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-3 rounded-lg bg-red-100 text-red-700">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="p-3 rounded-lg bg-red-50 text-red-700">
            <div class="font-semibold mb-1">Erreurs :</div>
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Carte Avatar + PIN + Rôles --}}
        <div class="bg-white rounded-2xl shadow p-6 space-y-6">
            <div class="flex items-center gap-4">
                <img src="{{ auth()->user()->avatar_url }}" alt="Avatar" class="h-16 w-16 rounded-xl object-cover border">
                <div>
                    <div class="font-semibold text-lg">{{ auth()->user()->name }}</div>
                    <div class="text-sm text-gray-500">{{ auth()->user()->email }}</div>
                    <div class="text-xs text-gray-500 mt-1">
                        Rôles : {{ auth()->user()->getRoleNames()->implode(', ') ?: '—' }}
                    </div>
                </div>
            </div>

            {{-- Upload avatar --}}
            <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="space-y-2">
                @csrf
                <label class="block text-sm font-medium">Changer d’avatar</label>
                <input type="file" name="avatar" accept="image/*" class="block w-full text-sm">
                <div class="flex gap-2">
                    <button class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white">Mettre à jour</button>
                    @if(auth()->user()->avatar_path)
                        <form method="POST" action="{{ route('profile.avatar.delete') }}">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1.5 rounded-lg bg-gray-200 text-gray-800">Supprimer</button>
                        </form>
                    @endif
                </div>
                <p class="text-xs text-gray-500">PNG/JPG jusqu’à 2 Mo.</p>
            </form>

            {{-- PIN --}}
            <form method="POST" action="{{ route('profile.pin') }}" class="space-y-3">
                @csrf
                <div class="text-sm font-medium">Code PIN (6 chiffres)</div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input name="pin" type="password" inputmode="numeric" pattern="\d{6}" maxlength="6" placeholder="******" class="border rounded-lg px-3 py-2">
                    <input name="pin_confirm" type="password" inputmode="numeric" pattern="\d{6}" maxlength="6" placeholder="******" class="border rounded-lg px-3 py-2">
                    <input name="current_pass" type="password" placeholder="Mot de passe actuel" class="border rounded-lg px-3 py-2">
                </div>
                <button class="px-3 py-1.5 rounded-lg bg-gray-900 text-white">Mettre à jour le PIN</button>
            </form>
        </div>

        {{-- Colonne droite : Infos, Notifications, Password, Danger --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Infos profil --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <div class="text-lg font-semibold mb-4">Informations du profil</div>
                <form class="grid md:grid-cols-2 gap-4" method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    <div>
                        <label class="block text-sm mb-1">Nom</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="w-full border rounded-lg px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-sm mb-1">Langue</label>
                        <select name="locale" class="w-full border rounded-lg px-3 py-2">
                            @php $locales = ['fr'=>'Français','en'=>'English','nl'=>'Nederlands']; @endphp
                            @foreach($locales as $key => $label)
                                <option value="{{ $key }}" @selected(old('locale', auth()->user()->locale ?? 'fr') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm mb-1">Fuseau horaire</label>
                        <select name="timezone" class="w-full border rounded-lg px-3 py-2">
                            @php $tzs = ['Europe/Brussels','Europe/Paris','UTC']; @endphp
                            @foreach($tzs as $tz)
                                <option value="{{ $tz }}" @selected(old('timezone', auth()->user()->timezone ?? 'Europe/Brussels') === $tz)>{{ $tz }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <button class="px-4 py-2 rounded-lg bg-emerald-600 text-white">Enregistrer</button>
                    </div>
                </form>
            </div>

            {{-- Préférences notifications --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <div class="text-lg font-semibold mb-4">Notifications</div>
                <form method="POST" action="{{ route('profile.notifications') }}" class="space-y-3">
                    @csrf
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="notify_inapp" value="1" @checked(auth()->user()->notify_inapp) class="rounded">
                        <span>Notifications dans l’application (cloche)</span>
                    </label>
                    <br>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="notify_mail" value="1" @checked(auth()->user()->notify_mail) class="rounded">
                        <span>Notifications par email</span>
                    </label>
                    <div>
                        <button class="px-4 py-2 rounded-lg bg-gray-900 text-white">Mettre à jour</button>
                    </div>
                    <p class="text-xs text-gray-500">Astuce : configure le mailer dans <code>.env</code> (Mailpit/Mailtrap) pour recevoir les emails.</p>
                </form>
            </div>

            {{-- Mot de passe --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <div class="text-lg font-semibold mb-4">Changer de mot de passe</div>
                <form method="POST" action="{{ route('profile.password') }}" class="grid md:grid-cols-3 gap-3">
                    @csrf
                    <input type="password" name="current_password" placeholder="Mot de passe actuel" class="border rounded-lg px-3 py-2">
                    <input type="password" name="password" placeholder="Nouveau mot de passe" class="border rounded-lg px-3 py-2">
                    <input type="password" name="password_confirmation" placeholder="Confirmer" class="border rounded-lg px-3 py-2">
                    <div class="md:col-span-3">
                        <button class="px-4 py-2 rounded-lg bg-gray-200 text-gray-800">Changer</button>
                    </div>
                </form>
            </div>

            {{-- Zone danger --}}
            <div class="bg-white rounded-2xl shadow p-6 border border-red-200">
                <div class="text-lg font-semibold text-red-700 mb-2">Danger</div>
                <p class="text-sm text-gray-600 mb-3">La suppression est définitive (données liées à l’utilisateur comprises).</p>
                <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Supprimer définitivement votre compte ?')">
                    @csrf @method('DELETE')
                    <input type="text" name="confirm" placeholder='Tape "DELETE" pour confirmer' class="border rounded-lg px-3 py-2">
                    <button class="ml-2 px-4 py-2 rounded-lg bg-red-600 text-white">Supprimer le compte</button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
