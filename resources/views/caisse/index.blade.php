@extends('layouts.app')

@section('title', 'Caisse')
@section('page-title', 'Gestion de Caisse')

@section('content')

    {{-- Sélecteur de date --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" action="{{ route('caisse.index') }}" class="flex items-center gap-4 flex-wrap">
            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-700">📅 Date :</label>
                <input type="date" name="date"
                    value="{{ $date->format('Y-m-d') }}"
                    max="{{ now()->format('Y-m-d') }}"
                    onchange="this.form.submit()"
                    class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>
            <span class="text-sm text-gray-500">
                {{ $date->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </span>
            @if($date->format('Y-m-d') !== now()->format('Y-m-d'))
                <a href="{{ route('caisse.index') }}"
                    class="text-xs bg-yellow-100 text-yellow-700 hover:bg-yellow-200 px-3 py-1.5 rounded-lg transition">
                    Aujourd'hui
                </a>
            @endif
        </form>
    </div>

    {{-- Cartes résumé --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        {{-- Total du jour --}}
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-yellow-500">
            <p class="text-xs text-gray-500 mb-1">💰 Total encaissé</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($totalJour, 0, ',', ' ') }}</p>
            <p class="text-xs text-gray-400 mt-1">FCFA</p>
        </div>

        {{-- Nombre de ventes --}}
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
            <p class="text-xs text-gray-500 mb-1">🧾 Ventes réalisées</p>
            <p class="text-2xl font-bold text-gray-800">{{ $nombreVentes }}</p>
            <p class="text-xs text-gray-400 mt-1">transactions</p>
        </div>

        {{-- Panier moyen --}}
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500">
            <p class="text-xs text-gray-500 mb-1">📊 Panier moyen</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($panierMoyen, 0, ',', ' ') }}</p>
            <p class="text-xs text-gray-400 mt-1">FCFA / vente</p>
        </div>

        {{-- Nombre de caissiers actifs --}}
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-purple-500">
            <p class="text-xs text-gray-500 mb-1">👤 Caissiers actifs</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalParCaissier->count() }}</p>
            <p class="text-xs text-gray-400 mt-1">aujourd'hui</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Répartition par mode de paiement --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-800 mb-4">💳 Par mode de paiement</h2>
            @if($totalJour > 0)
                <div class="space-y-3">
                    @php
                        $modes = [
                            'cash'         => ['label' => '💵 Espèces',      'color' => 'bg-green-500'],
                            'cheque'       => ['label' => '🧾 Chèque',       'color' => 'bg-blue-500'],
                            'orange_money' => ['label' => '🟠 Orange Money', 'color' => 'bg-orange-500'],
                            'mtn_money'    => ['label' => '🟡 MTN Money',    'color' => 'bg-yellow-500'],
                        ];
                    @endphp
                    @foreach($modes as $key => $mode)
                        @php $montant = $totalParMode[$key]; $pct = $totalJour > 0 ? round($montant / $totalJour * 100) : 0; @endphp
                        @if($montant > 0)
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-700">{{ $mode['label'] }}</span>
                                <span class="font-semibold text-gray-800">{{ number_format($montant, 0, ',', ' ') }} F</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="{{ $mode['color'] }} h-2 rounded-full transition-all"
                                    style="width: {{ $pct }}%"></div>
                            </div>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $pct }}% du total</p>
                        </div>
                        @endif
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400 text-center py-6">Aucune vente ce jour.</p>
            @endif
        </div>

        {{-- Répartition par caissier --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-800 mb-4">👤 Par caissier</h2>
            @if($totalParCaissier->count() > 0)
                <div class="space-y-3">
                    @foreach($totalParCaissier as $caissier)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-yellow-500 flex items-center justify-center text-gray-900 font-bold text-sm">
                                {{ strtoupper(substr($caissier['name'], 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $caissier['name'] }}</p>
                                <p class="text-xs text-gray-500">{{ $caissier['count'] }} vente(s)</p>
                            </div>
                        </div>
                        <p class="text-sm font-bold text-yellow-600">
                            {{ number_format($caissier['total'], 0, ',', ' ') }} F
                        </p>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400 text-center py-6">Aucun caissier actif ce jour.</p>
            @endif
        </div>

        {{-- Résumé rapide --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-800 mb-4">📈 Résumé financier</h2>
            <div class="space-y-3">
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-600">Total encaissé</span>
                    <span class="text-sm font-bold text-green-600">{{ number_format($totalJour, 0, ',', ' ') }} F</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-600">Espèces</span>
                    <span class="text-sm font-medium text-gray-800">{{ number_format($totalParMode['cash'], 0, ',', ' ') }} F</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-600">Mobile Money</span>
                    <span class="text-sm font-medium text-gray-800">
                        {{ number_format($totalParMode['orange_money'] + $totalParMode['mtn_money'], 0, ',', ' ') }} F
                    </span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-600">Chèque</span>
                    <span class="text-sm font-medium text-gray-800">{{ number_format($totalParMode['cheque'], 0, ',', ' ') }} F</span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-sm text-gray-600">Nb. transactions</span>
                    <span class="text-sm font-bold text-blue-600">{{ $nombreVentes }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Détail des ventes du jour --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h2 class="text-base font-semibold text-gray-800 mb-4">🧾 Détail des ventes du jour</h2>

        @if($sales->isEmpty())
            <div class="text-center text-gray-400 py-8">
                <p class="text-3xl mb-2">💰</p>
                <p class="text-sm">Aucune vente enregistrée pour cette date.</p>
                <a href="{{ route('sales.create') }}"
                    class="mt-3 inline-block bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm">
                    Enregistrer une vente
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-left">
                            <th class="px-3 py-2">#</th>
                            <th class="px-3 py-2">Heure</th>
                            <th class="px-3 py-2">Caissier</th>
                            <th class="px-3 py-2">Client</th>
                            <th class="px-3 py-2 text-center">Articles</th>
                            <th class="px-3 py-2 text-right">Total</th>
                            <th class="px-3 py-2">Paiement</th>
                            <th class="px-3 py-2">Reçu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($sales as $sale)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-3 py-2 text-gray-400 text-xs">#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-3 py-2 text-gray-600 text-xs">{{ $sale->created_at->format('H:i') }}</td>
                            <td class="px-3 py-2 text-gray-700 text-xs">{{ $sale->user->name }}</td>
                            <td class="px-3 py-2 text-xs">
                                @if($sale->client)
                                    <span class="text-yellow-600">⭐ {{ $sale->client->name }}</span>
                                @else
                                    <span class="text-gray-400">Passager</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-center text-gray-600 text-xs">{{ $sale->details->count() }}</td>
                            <td class="px-3 py-2 text-right font-bold text-gray-800 text-xs">
                                {{ number_format($sale->total_amount, 0, ',', ' ') }} F
                            </td>
                            <td class="px-3 py-2">
                                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">
                                    {{ $sale->payment_label }}
                                </span>
                            </td>
                            <td class="px-3 py-2">
                                <a href="{{ route('sales.receipt', $sale) }}"
                                    class="text-xs bg-green-100 text-green-700 hover:bg-green-200 px-2 py-0.5 rounded-lg transition">
                                    🧾 Voir
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-yellow-50 border-t-2 border-yellow-200">
                            <td colspan="5" class="px-3 py-3 text-sm font-bold text-gray-700">TOTAL DU JOUR</td>
                            <td class="px-3 py-3 text-right text-sm font-bold text-yellow-600">
                                {{ number_format($totalJour, 0, ',', ' ') }} FCFA
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>

@endsection