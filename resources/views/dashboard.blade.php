@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')

    {{-- SALUTATION --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                👋 Bonjour, {{ Auth::user()->name }} !
            </h2>
            <p class="text-sm text-slate-400 mt-0.5">{{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</p>
        </div>
        <a href="{{ route('sales.create') }}"
            class="hidden md:flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-4 py-2.5 rounded-xl text-sm transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle vente
        </a>
    </div>

    {{-- CARTES STATS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white rounded-2xl shadow-sm p-5 border border-slate-100 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <span class="text-lg">💰</span>
                </div>
                <span class="text-xs font-medium text-yellow-600 bg-yellow-50 px-2 py-0.5 rounded-full">Aujourd'hui</span>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($caJour, 0, ',', ' ') }}</p>
            <p class="text-xs text-slate-400 mt-1">FCFA — CA du jour</p>
            <div class="mt-3 h-1 bg-slate-100 rounded-full">
                <div class="h-1 bg-yellow-500 rounded-full" style="width: 70%"></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-5 border border-slate-100 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <span class="text-lg">🧾</span>
                </div>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">Aujourd'hui</span>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $nbVentes }}</p>
            <p class="text-xs text-slate-400 mt-1">Ventes enregistrées</p>
            <div class="mt-3 h-1 bg-slate-100 rounded-full">
                <div class="h-1 bg-blue-500 rounded-full" style="width: 50%"></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-5 border border-slate-100 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                    <span class="text-lg">📦</span>
                </div>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Stock</span>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $totalProduits }}</p>
            <p class="text-xs text-slate-400 mt-1">Références en stock</p>
            <div class="mt-3 h-1 bg-slate-100 rounded-full">
                <div class="h-1 bg-green-500 rounded-full" style="width: 85%"></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-5 border border-slate-100 hover:shadow-md transition
            {{ $nbAlertes > 0 ? 'border-red-200 bg-red-50' : '' }}">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 {{ $nbAlertes > 0 ? 'bg-red-100' : 'bg-slate-100' }} rounded-xl flex items-center justify-center">
                    <span class="text-lg">⚠️</span>
                </div>
                <span class="text-xs font-medium {{ $nbAlertes > 0 ? 'text-red-600 bg-red-100' : 'text-slate-500 bg-slate-100' }} px-2 py-0.5 rounded-full">
                    Alertes
                </span>
            </div>
            <p class="text-2xl font-bold {{ $nbAlertes > 0 ? 'text-red-600' : 'text-slate-800' }}">{{ $nbAlertes }}</p>
            <p class="text-xs text-slate-400 mt-1">Produit(s) en rupture</p>
            <div class="mt-3 h-1 bg-slate-100 rounded-full">
                <div class="h-1 {{ $nbAlertes > 0 ? 'bg-red-500' : 'bg-slate-300' }} rounded-full"
                    style="width: {{ $nbAlertes > 0 ? '100%' : '0%' }}"></div>
            </div>
        </div>
    </div>

    {{-- CA DU MOIS --}}
    <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl p-5 mb-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-400 mb-1">📅 Chiffre d'affaires du mois</p>
                <p class="text-3xl font-bold text-white">
                    {{ number_format($caMois, 0, ',', ' ') }}
                    <span class="text-lg font-normal text-slate-400">FCFA</span>
                </p>
                <p class="text-xs text-slate-500 mt-1">{{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
            </div>
            <div class="text-right">
                <div class="w-16 h-16 bg-yellow-500/20 rounded-2xl flex items-center justify-center mb-2">
                    <span class="text-2xl">📊</span>
                </div>
                <a href="{{ route('caisse.index') }}"
                    class="text-xs bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold px-3 py-1.5 rounded-lg transition">
                    Voir la caisse →
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">

        {{-- GRAPHIQUE 7 JOURS --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-5 border border-slate-100">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-sm font-bold text-slate-800">📈 Ventes des 7 derniers jours</h2>
                <span class="text-xs text-slate-400 bg-slate-50 px-2 py-1 rounded-lg border border-slate-200">
                    Cette semaine
                </span>
            </div>
            @php $maxVal = $ventes7Jours->max('total') ?: 1; @endphp
            <div class="flex items-end gap-2 h-44">
                @foreach($ventes7Jours as $jour)
                @php $hauteur = round(($jour['total'] / $maxVal) * 100); @endphp
                <div class="flex-1 flex flex-col items-center gap-1.5">
                    @if($jour['total'] > 0)
                    <span class="text-xs text-slate-400 font-medium">
                        {{ number_format($jour['total'] / 1000, 0) }}k
                    </span>
                    @else
                    <span class="text-xs text-slate-200">0</span>
                    @endif
                    <div class="w-full rounded-t-xl transition-all duration-700 relative group cursor-pointer
                        {{ $jour['date'] == \Carbon\Carbon::today()->format('d/m') ? 'bg-yellow-500 shadow-lg shadow-yellow-200' : 'bg-slate-200 hover:bg-slate-300' }}"
                        style="height: {{ max($hauteur, 6) }}%">
                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-xs px-2 py-1 rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-10">
                            {{ number_format($jour['total'], 0, ',', ' ') }} F
                        </div>
                    </div>
                    <span class="text-xs font-medium text-slate-500">{{ $jour['date'] }}</span>
                    <span class="text-xs text-slate-400">{{ $jour['count'] }}v</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- TOP 5 PRODUITS --}}
        <div class="bg-white rounded-2xl shadow-sm p-5 border border-slate-100">
            <h2 class="text-sm font-bold text-slate-800 mb-4">🏆 Top 5 Produits</h2>
            @if($topProduits->isEmpty())
                <div class="text-center py-8">
                    <p class="text-3xl mb-2">📊</p>
                    <p class="text-xs text-slate-400">Aucune vente encore.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($topProduits as $i => $produit)
                    @php
                        $badges = ['bg-yellow-500 text-white', 'bg-slate-400 text-white', 'bg-orange-400 text-white', 'bg-slate-100 text-slate-600', 'bg-slate-100 text-slate-600'];
                    @endphp
                    <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition">
                        <span class="w-6 h-6 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0 {{ $badges[$i] ?? 'bg-slate-100 text-slate-600' }}">
                            {{ $i + 1 }}
                        </span>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-slate-800 truncate">{{ $produit->name }}</p>
                            <p class="text-xs text-slate-400">{{ $produit->total_vendu }} unités</p>
                        </div>
                        <span class="text-xs font-bold text-yellow-600 whitespace-nowrap">
                            {{ number_format($produit->total_ca / 1000, 0) }}k F
                        </span>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- DERNIÈRES VENTES --}}
        <div class="bg-white rounded-2xl shadow-sm p-5 border border-slate-100">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-sm font-bold text-slate-800">🧾 Dernières ventes</h2>
                <a href="{{ route('sales.index') }}"
                    class="text-xs text-yellow-600 hover:text-yellow-700 font-medium bg-yellow-50 hover:bg-yellow-100 px-3 py-1 rounded-lg transition">
                    Voir tout →
                </a>
            </div>
            @if($dernieresVentes->isEmpty())
                <div class="text-center py-8">
                    <p class="text-3xl mb-2">🧾</p>
                    <p class="text-xs text-slate-400">Aucune vente enregistrée.</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($dernieresVentes as $vente)
                    <div class="flex items-center justify-between p-3 bg-slate-50 hover:bg-slate-100 rounded-xl transition">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-sm">
                                {{ $vente->client ? '⭐' : '👤' }}
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-800">
                                    {{ $vente->client ? $vente->client->name : 'Client passager' }}
                                </p>
                                <p class="text-xs text-slate-400">
                                    {{ $vente->created_at->format('d/m à H:i') }} — {{ $vente->user->name }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold text-slate-800">{{ number_format($vente->total_amount, 0, ',', ' ') }} F</p>
                            <a href="{{ route('sales.receipt', $vente) }}"
                                class="text-xs text-green-600 hover:underline">Reçu</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ALERTES STOCK --}}
        <div class="bg-white rounded-2xl shadow-sm p-5 border border-slate-100">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-sm font-bold text-slate-800">⚠️ Alertes Stock Bas</h2>
                @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.products.index') }}"
                    class="text-xs text-yellow-600 hover:text-yellow-700 font-medium bg-yellow-50 hover:bg-yellow-100 px-3 py-1 rounded-lg transition">
                    Gérer →
                </a>
                @endif
            </div>
            @if($alertesStock->isEmpty())
                <div class="text-center py-8">
                    <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <span class="text-2xl">✅</span>
                    </div>
                    <p class="text-sm font-semibold text-green-600">Tous les stocks sont OK !</p>
                    <p class="text-xs text-slate-400 mt-1">Aucune alerte en cours</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($alertesStock as $produit)
                    <div class="flex items-center justify-between p-3 bg-red-50 border border-red-100 hover:bg-red-100 rounded-xl transition">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                                <span class="text-sm">📦</span>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-800">{{ $produit->name }}</p>
                                <p class="text-xs text-slate-400">Réf: {{ $produit->reference }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-bold text-red-600">{{ $produit->quantity }} restant(s)</span>
                            <p class="text-xs text-slate-400">Seuil: {{ $produit->alert_threshold }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

@endsection