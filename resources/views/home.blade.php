<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GESTPHAR — Logiciel de Gestion de Pharmacie Hors-Ligne</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-gestphar.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Barre de navigation -->
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-gestphar.png') }}"
                     alt="Logo Gestphar"
                     class="w-10 h-10 rounded-xl object-cover shadow-sm border border-slate-200">
                <span class="font-bold text-xl tracking-tight text-slate-900">GESTPHAR</span>
            </a>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition">
                        Mon Espace Client
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-700 hover:text-emerald-600 px-3 py-2 transition">
                        Se connecter
                    </a>
                    <a href="{{ route('register') }}" class="bg-slate-900 hover:bg-emerald-600 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-sm transition">
                        Créer un compte
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Section principale -->
    <main class="flex-1 flex items-center">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-16 text-center">
            <img src="{{ asset('images/logo-gestphar.png') }}"
                 alt="Gestphar"
                 class="w-24 h-24 mx-auto mb-6 rounded-2xl shadow-md border border-slate-200 object-cover">

            <span class="inline-block px-3.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 mb-6">
                Solution Windows 100 % Hors-Ligne • RDC
            </span>

            <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Gérez votre pharmacie avec précision, <span class="text-emerald-600">même sans internet.</span>
            </h1>

            <p class="mt-6 text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                Suivi des stocks en temps réel, alertes de péremption, facturation rapide et rapports journaliers. 
                Téléchargez les dernières versions officielles de <strong>GESTPHAR</strong> et activez votre licence par Mobile Money.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-base px-8 py-4 rounded-xl shadow-md transition">
                        Accéder aux téléchargements
                    </a>
                @else
                    <a href="{{ route('register') }}" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-base px-8 py-4 rounded-xl shadow-md transition">
                        Créer un compte client
                    </a>
                    <a href="{{ route('login') }}" class="w-full sm:w-auto bg-white hover:bg-slate-100 text-slate-800 border border-slate-300 font-semibold text-base px-8 py-4 rounded-xl transition">
                        J'ai déjà un compte
                    </a>
                @endauth
            </div>

            <!-- 3 avantages clés -->
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="text-2xl mb-3">⚡</div>
                    <h3 class="font-bold text-slate-900">Fonctionnement Hors-Ligne</h3>
                    <p class="text-sm text-slate-600 mt-1">Vos ventes et votre inventaire continuent de tourner à pleine vitesse sans dépendre de la connexion internet.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="text-2xl mb-3">📱</div>
                    <h3 class="font-bold text-slate-900">Paiement Mobile Money</h3>
                    <p class="text-sm text-slate-600 mt-1">Réglez vos mises à jour facilement via M-Pesa, Airtel Money, Orange Money ou Afrimoney.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="text-2xl mb-3">🔒</div>
                    <h3 class="font-bold text-slate-900">Téléchargement Sécurisé</h3>
                    <p class="text-sm text-slate-600 mt-1">Accès immédiat à l'installateur Windows officiel et à votre clé de licence personnelle après validation.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} GESTPHAR — Portail officiel de distribution.
    </footer>
</body>
</html>
