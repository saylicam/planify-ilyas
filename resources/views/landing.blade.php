{{-- resources/views/landing.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Planify — Planification de shifts pour équipes</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    {{-- Header --}}
    <header class="border-b bg-white">
      <div class="max-w-7xl mx-auto h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
          <span class="inline-grid h-9 w-9 place-items-center rounded-xl bg-emerald-600 text-white font-semibold">P</span>
          <span class="font-semibold text-lg">Planify</span>
        </a>

        {{-- Nav desktop --}}
        <nav class="hidden md:flex items-center gap-4">
          <a href="#features" class="text-sm text-gray-700 hover:text-gray-900">Fonctionnalités</a>
          <a href="#how" class="text-sm text-gray-700 hover:text-gray-900">Comment ça marche</a>
          <a href="#contact" class="text-sm text-gray-700 hover:text-gray-900">Contact</a>
          <a href="{{ route('login') }}" class="ml-2 inline-flex items-center px-4 py-2 rounded-md border border-emerald-600 text-emerald-700 hover:bg-emerald-50">Se connecter</a>
          @if (Route::has('register'))
          <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">S’inscrire</a>
          @endif
        </nav>

        {{-- Bouton burger --}}
        <button id="menuBtn" class="md:hidden p-2 rounded-md text-gray-700 hover:bg-gray-100" aria-expanded="false" aria-controls="mobileMenu" aria-label="Ouvrir le menu">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" id="menuIconOpen">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <svg class="h-6 w-6 hidden" fill="none" stroke="currentColor" id="menuIconClose">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      {{-- Menu mobile --}}
      <div id="mobileMenu" class="hidden md:hidden border-t bg-white">
        <div class="px-4 py-3 space-y-2">
          <a href="#features" class="block text-gray-700">Fonctionnalités</a>
          <a href="#how" class="block text-gray-700">Comment ça marche</a>
          <a href="#contact" class="block text-gray-700">Contact</a>
          <a href="{{ route('login') }}" class="block mt-2 px-4 py-2 rounded-md bg-emerald-600 text-white text-center">Se connecter</a>
          @if (Route::has('register'))
          <a href="{{ route('register') }}" class="block px-4 py-2 rounded-md border text-center">S’inscrire</a>
          @endif
        </div>
      </div>
    </header>

    {{-- Hero --}}
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 grid md:grid-cols-2 gap-10 items-center">
            <div>
                <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight">
                    Planifiez vos équipes <span class="text-emerald-600">sans prise de tête</span>
                </h1>
                <p class="mt-4 text-lg text-gray-600">
                    Planify est un outil simple et pro pour publier vos shifts, recevoir des demandes,
                    valider en 1 clic et visualiser le planning par semaine ou par mois.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-5 py-3 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">
                        Démarrer
                    </a>
                    <a href="#features" class="inline-flex items-center px-5 py-3 rounded-lg border hover:bg-gray-50">
                        Voir les fonctionnalités
                    </a>
                </div>
                <div class="mt-6 text-sm text-gray-500">
                    Pour les entreprises : magasins, clubs, entrepôts, bureaux et plus.
                </div>
            </div>
            <div class="relative">
                <div class="rounded-2xl border bg-gradient-to-br from-emerald-50 to-white p-4 shadow-sm">
                    {{-- Mockup planning --}}
                    <div class="rounded-xl border bg-white">
                        <div class="px-4 py-3 border-b flex items-center justify-between">
                            <div class="font-semibold">Planning — Semaine</div>
                            <div class="text-xs text-gray-500">Vue démo</div>
                        </div>
                        <div class="grid grid-cols-7 gap-1 p-3 text-[11px]">
                            @foreach (['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'] as $d)
                                <div class="bg-gray-50 rounded p-2">
                                    <div class="text-gray-600 mb-1">{{ $d }}</div>
                                    <div class="rounded border border-emerald-200 bg-emerald-50 p-1">Caisse 09:00–17:00</div>
                                    <div class="mt-1 rounded border border-emerald-200 bg-emerald-50 p-1">Surgelés 06:00–14:00</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-3 -left-3 h-20 w-20 rounded-full bg-emerald-200/50 blur-2xl"></div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold">Ce que Planify fait pour vous</h2>
            <p class="text-gray-600 mt-1">Conçu pour les équipes terrain et les managers.</p>

            <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white border rounded-xl p-5">
                    <div class="text-2xl">🗓️</div>
                    <div class="mt-2 font-semibold">Planning semaine & mois</div>
                    <p class="text-gray-600 text-sm mt-1">
                        Visualisez rapidement vos shifts, naviguez d’une semaine à l’autre, ou passez en vue mensuelle.
                    </p>
                </div>
                <div class="bg-white border rounded-xl p-5">
                    <div class="text-2xl">✅</div>
                    <div class="mt-2 font-semibold">Demandes & validations</div>
                    <p class="text-gray-600 text-sm mt-1">
                        Les employés réclament un shift, vous validez en un clic, la capacité se met à jour automatiquement.
                    </p>
                </div>
                <div class="bg-white border rounded-xl p-5">
                    <div class="text-2xl">📊</div>
                    <div class="mt-2 font-semibold">Tableau de bord & KPIs</div>
                    <p class="text-gray-600 text-sm mt-1">
                        Heures approuvées, shifts ouverts, et suivi par rayon / club, tout est centralisé.
                    </p>
                </div>
                <div class="bg-white border rounded-xl p-5">
                    <div class="text-2xl">💼</div>
                    <div class="mt-2 font-semibold">Adapté aux entreprises</div>
                    <p class="text-gray-600 text-sm mt-1">
                        Magasins alimentaires (Caisse, Surgelés, Fruits & légumes) ou clubs multi-villes (Wavre, LLN, Namur).
                    </p>
                </div>
                <div class="bg-white border rounded-xl p-5">
                    <div class="text-2xl">🔐</div>
                    <div class="mt-2 font-semibold">Rôles & permissions</div>
                    <p class="text-gray-600 text-sm mt-1">
                        Admin, Manager, Employé : chacun voit et fait exactement ce qu’il doit.
                    </p>
                </div>
                <div class="bg-white border rounded-xl p-5">
                    <div class="text-2xl">⚡</div>
                    <div class="mt-2 font-semibold">Simple & rapide</div>
                    <p class="text-gray-600 text-sm mt-1">
                        Interface claire, actions en un clic. Résultat : moins d’emails, plus d’efficacité.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section id="how" class="py-16 bg-white border-t">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold">Comment ça marche ?</h2>
            <div class="mt-6 grid md:grid-cols-3 gap-4">
                <div class="rounded-xl border p-5">
                    <div class="text-sm uppercase text-gray-500">Étape 1</div>
                    <div class="font-semibold mt-1">Publiez des shifts</div>
                    <p class="text-gray-600 text-sm mt-1">Choisissez le rayon / club, l’horaire et la capacité.</p>
                </div>
                <div class="rounded-xl border p-5">
                    <div class="text-sm uppercase text-gray-500">Étape 2</div>
                    <div class="font-semibold mt-1">Les employés réclament</div>
                    <p class="text-gray-600 text-sm mt-1">Ils se positionnent sur les créneaux disponibles.</p>
                </div>
                <div class="rounded-xl border p-5">
                    <div class="text-sm uppercase text-gray-500">Étape 3</div>
                    <div class="font-semibold mt-1">Vous validez</div>
                    <p class="text-gray-600 text-sm mt-1">En un clic, c’est attribué et visible dans le planning.</p>
                </div>
            </div>
            <div class="mt-8">
                <a href="{{ route('login') }}" class="inline-flex items-center px-5 py-3 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">
                    Se connecter
                </a>
                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="ml-2 inline-flex items-center px-5 py-3 rounded-lg border hover:bg-gray-50">
                    Créer un compte
                </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer id="contact" class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-sm text-gray-600">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>© {{ date('Y') }} Planify — Tous droits réservés.</div>
                <div class="flex gap-4">
                    <a href="#" class="hover:text-gray-900">Conditions</a>
                    <a href="#" class="hover:text-gray-900">Confidentialité</a>
                    <a href="mailto:contact@planify.app" class="hover:text-gray-900">contact@planify.app</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Script pour le menu burger --}}
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('menuBtn');
        const menu = document.getElementById('mobileMenu');
        const openIcon = document.getElementById('menuIconOpen');
        const closeIcon = document.getElementById('menuIconClose');

        btn?.addEventListener('click', () => {
          const isOpen = !menu.classList.contains('hidden');
          menu.classList.toggle('hidden');
          openIcon.classList.toggle('hidden', !isOpen ? true : false);
          closeIcon.classList.toggle('hidden', !isOpen ? false : true);
          btn.setAttribute('aria-expanded', String(!isOpen));
        });
      });
    </script>
</body>
</html>
