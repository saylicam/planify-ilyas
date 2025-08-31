{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Planify — Accueil</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-gray-50 text-gray-900">
  <header class="border-b bg-white">
    <div class="mx-auto max-w-7xl h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-2">
        <span class="inline-grid h-9 w-9 place-items-center rounded-xl bg-emerald-600 text-white font-semibold">P</span>
        <span class="font-semibold text-lg">Planify</span>
      </a>
      <nav class="hidden sm:flex items-center gap-3">
        <a href="#features" class="text-sm text-gray-700 hover:text-gray-900">Fonctionnalités</a>
        <a href="#how" class="text-sm text-gray-700 hover:text-gray-900">Comment ça marche</a>
        <a href="{{ route('login') }}" class="ml-3 inline-flex items-center px-4 py-2 rounded-md border border-emerald-600 text-emerald-700 hover:bg-emerald-50">Se connecter</a>
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">S’inscrire</a>
        @endif
      </nav>
      <div class="sm:hidden">
        <a href="{{ route('login') }}" class="px-3 py-2 rounded-md bg-emerald-600 text-white">Connexion</a>
      </div>
    </div>
  </header>

  <main>
    {{-- Hero --}}
    <section class="bg-white">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16 md:py-24 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        <div class="text-center lg:text-left">
          <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
            Planifiez, <span class="text-emerald-700">pointez</span> et pilotez vos équipes
          </h1>
          <p class="mt-4 text-gray-600 text-base sm:text-lg">
            Publiez des shifts, recevez des demandes, validez en un clic. Une interface claire qui s’adapte parfaitement au mobile.
          </p>
          <div class="mt-6 flex flex-col sm:flex-row gap-3 sm:justify-start justify-center">
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">Se connecter</a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-md border border-gray-300 hover:bg-gray-50">Créer un compte</a>
            @endif
          </div>
          <ul class="mt-6 space-y-2 text-sm text-gray-700">
            <li>✅ Planning semaine & mois</li>
            <li>✅ Marché de créneaux</li>
            <li>✅ Pointage par PIN du jour</li>
            <li>✅ Notifications pour managers</li>
          </ul>
        </div>

        {{-- Aperçu visuel compact (responsive) --}}
        <div class="relative">
          <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
            <div class="h-8 bg-gray-100 flex items-center gap-1 px-3">
              <span class="h-3 w-3 rounded-full bg-red-400"></span>
              <span class="h-3 w-3 rounded-full bg-yellow-400"></span>
              <span class="h-3 w-3 rounded-full bg-green-400"></span>
              <span class="ml-3 text-xs text-gray-500">Aperçu planning</span>
            </div>
            <div class="p-4">
              <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach (['Épicerie','Crèmerie','Caisse','Surgelés','Boucherie','Fruits & Légumes'] as $tag)
                  <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3">
                    <div class="text-sm font-medium text-emerald-900">{{ $tag }}</div>
                    <div class="text-xs text-emerald-800/80 mt-1">08:00–16:00 • cap. 2</div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
          <div class="absolute -inset-2 -z-10 blur-2xl bg-emerald-200/30 rounded-3xl"></div>
        </div>
      </div>
    </section>

    {{-- Features --}}
    <section id="features" class="py-12 sm:py-16">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold">Fonctionnalités</h2>
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          @foreach ([
            ['🗓️','Planning semaine & mois','Naviguez facilement et visualisez la capacité.'],
            ['✅','Demandes & validations','Réclamer / approuver en un clic.'],
            ['📊','KPIs & tableau de bord','Heures approuvées, shifts ouverts, membres.'],
          ] as [$icon,$title,$txt])
            <div class="bg-white border rounded-xl p-5">
              <div class="text-2xl">{{ $icon }}</div>
              <div class="mt-2 font-semibold">{{ $title }}</div>
              <p class="text-gray-600 text-sm mt-1">{{ $txt }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    {{-- How --}}
    <section id="how" class="py-12 sm:py-16 bg-white border-t">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold">Comment ça marche ?</h2>
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
          @foreach ([
            ['Étape 1','Publiez des shifts'],
            ['Étape 2','Les employés réclament'],
            ['Étape 3','Vous validez'],
          ] as [$step,$title])
            <div class="rounded-xl border p-5">
              <div class="text-sm uppercase text-gray-500">{{ $step }}</div>
              <div class="font-semibold mt-1">{{ $title }}</div>
            </div>
          @endforeach
        </div>
        <div class="mt-8 flex flex-col sm:flex-row gap-3">
          <a href="{{ route('login') }}" class="inline-flex items-center px-5 py-3 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">Se connecter</a>
          @if (Route::has('register'))
            <a href="{{ route('register') }}" class="inline-flex items-center px-5 py-3 rounded-lg border hover:bg-gray-50">Créer un compte</a>
          @endif
        </div>
      </div>
    </section>
  </main>

  <footer class="py-8 text-center sm:text-left text-sm text-gray-500">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 sm:flex items-center justify-between gap-4">
      <p>&copy; {{ date('Y') }} Planify. Tous droits réservés.</p>
      <div class="mt-2 sm:mt-0 flex justify-center sm:justify-end gap-4">
        <a href="{{ route('login') }}" class="hover:text-gray-700">Connexion</a>
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="hover:text-gray-700">Créer un compte</a>
        @endif
      </div>
    </div>
  </footer>
</body>
</html>
