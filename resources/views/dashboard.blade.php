<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GESTPHAR — Espace Client & Téléchargements</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-gestphar.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Barre de navigation moderne -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-gestphar.png') }}"
                     alt="Logo Gestphar"
                     class="w-10 h-10 rounded-xl object-cover shadow-sm border border-slate-200">
                <div>
                    <span class="font-bold text-lg tracking-tight text-slate-900">GESTPHAR</span>
                    <span class="hidden sm:inline-block text-xs text-slate-400 ml-2">Portail Officiel</span>
                </div>
            </a>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-medium text-slate-700">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="cursor-pointer text-xs font-medium text-slate-600 hover:text-red-600 bg-slate-100 hover:bg-red-50 px-3 py-2 rounded-lg transition">
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="max-w-5xl mx-auto w-full py-10 px-4 sm:px-6 flex-1">
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Mises à jour & Téléchargements</h1>
            <p class="text-slate-500 text-sm mt-1">Téléchargez la dernière version hors-ligne de GESTPHAR et gérez vos licences d'activation.</p>
        </div>

        @if (session('status'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-3">
                <span>✅</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="space-y-6">
            @forelse ($releases as $release)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden transition hover:shadow-md">
                    <div class="p-6 sm:p-8 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2.5">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                    {{ $release->version }}
                                </span>
                                <span class="text-xs text-slate-400">Windows (64-bit) • ~900 Mo</span>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900">{{ $release->title }}</h2>
                            @if ($release->changelog)
                                <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line pt-1">{{ $release->changelog }}</p>
                            @endif
                        </div>

                        <div class="sm:text-right shrink-0 bg-slate-50 sm:bg-transparent p-3 sm:p-0 rounded-xl">
                            <span class="text-xs uppercase tracking-wider text-slate-400 block">Licence Mise à jour</span>
                            <span class="text-3xl font-extrabold text-slate-900">{{ number_format($release->price_usd, 2) }} <span class="text-lg font-semibold text-emerald-600">$</span></span>
                        </div>
                    </div>

                    <div class="bg-slate-50/80 border-t border-slate-100 p-6 sm:px-8">
                        @if (isset($userAccesses[$release->id]))
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-emerald-50/80 border border-emerald-200 p-4 rounded-xl">
                                <div>
                                    <p class="text-emerald-900 font-semibold text-sm flex items-center gap-2">
                                        <span>🔓</span> Logiciel déverrouillé et prêt
                                    </p>
                                    <p class="text-xs text-emerald-700 mt-1.5">
                                        Clé d'activation hors-ligne :
                                        <code class="ml-1 bg-white px-2.5 py-1 rounded-md border border-emerald-200 font-mono font-bold text-slate-900 select-all">{{ $userAccesses[$release->id] }}</code>
                                    </p>
                                </div>
                                <a href="{{ route('releases.download', $release) }}"
                                   class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm py-3 px-6 rounded-xl shadow-sm transition">
                                    <span>⬇️</span> Télécharger (.exe)
                                </a>
                            </div>
                        @elseif (isset($pendingTransactions[$release->id]))
                            <div class="bg-amber-50 border border-amber-200 p-4 rounded-xl flex items-start gap-3">
                                <span class="text-lg">⏳</span>
                                <div>
                                    <p class="text-amber-900 font-semibold text-sm">Vérification du paiement M-Pesa en cours</p>
                                    <p class="text-xs text-amber-800 mt-1">
                                        Référence transmise : <strong class="font-mono">{{ $pendingTransactions[$release->id] }}</strong>.
                                        Dès confirmation de réception, le bouton de téléchargement apparaîtra ici automatiquement.
                                    </p>
                                </div>
                            </div>

                        @else
                            <div class="space-y-4">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm bg-white p-3.5 rounded-xl border border-slate-200">
                                    <span class="text-slate-600">
                                        1. Envoyez <strong>{{ number_format($release->price_usd, 2) }} $</strong> sur M-Pesa (depuis M-Pesa, Airtel, Orange ou Afrimoney) :
                                    </span>
                                    <span class="font-mono font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-lg select-all">
                                        +243825075149
                                    </span>
                                </div>

                                <form action="{{ route('releases.pay', $release) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                    @csrf
                                    <div class="sm:col-span-3">
                                        <select name="network" required class="w-full rounded-xl border-slate-300 bg-white text-sm py-2.5 px-3 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                            <option value="M-Pesa">M-Pesa</option>
                                            <option value="Airtel Money">Airtel Money</option>
                                            <option value="Orange Money">Orange Money</option>
                                            <option value="Afrimoney">Afrimoney</option>
                                        </select>
                                    </div>

                                    <div class="sm:col-span-3">
                                        <input type="text" name="sender_phone" placeholder="Votre n° (ex: 082...)" required
                                               class="w-full rounded-xl border-slate-300 bg-white text-sm py-2.5 px-3 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                    </div>

                                    <div class="sm:col-span-4">
                                        <input type="text" name="mpesa_reference" placeholder="ID Transaction SMS" required
                                               class="w-full rounded-xl border-slate-300 bg-white text-sm py-2.5 px-3 shadow-sm uppercase font-mono focus:border-emerald-500 focus:ring-emerald-500">
                                    </div>

                                    <div class="sm:col-span-2">
                                        <button type="submit" class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-semibold text-sm py-2.5 px-4 rounded-xl shadow-sm transition">
                                            Confirmer
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                    <p class="text-slate-500 font-medium">Aucune version publiée pour le moment.</p>
                    <p class="text-xs text-slate-400 mt-1">Créez et publiez une version depuis votre panneau administrateur.</p>
                </div>
            @endforelse
        </div>
    </main>

    <footer class="border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} GESTPHAR — Tous droits réservés.
    </footer>
</body>
</html>
