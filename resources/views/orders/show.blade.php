@extends('layouts.app')

@section('title', 'Commande ' . $order->reference)
@section('page-title', 'Détail Commande — ' . $order->reference)

@section('content')

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg border border-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if($errors->has('error'))
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 rounded-lg border border-red-200">
            ❌ {{ $errors->first('error') }}
        </div>
    @endif

    <div class="max-w-4xl mx-auto space-y-5">

        {{-- HEADER COMMANDE --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800 font-mono">{{ $order->reference }}</h2>
                    <p class="text-sm text-gray-500 mt-1">Créée par {{ $order->user->name }} le {{ $order->order_date->format('d/m/Y') }}</p>
                </div>
                @php
                    $colors = ['en_attente' => 'yellow', 'confirmee' => 'blue', 'recue' => 'green', 'annulee' => 'red'];
                    $color = $colors[$order->status] ?? 'gray';
                @endphp
                <span class="px-4 py-2 rounded-full text-sm font-bold bg-{{ $color }}-100 text-{{ $color }}-700">
                    {{ $order->status_label }}
                </span>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-5">
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500">Fournisseur</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $order->supplier->name }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500">Date commande</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $order->order_date->format('d/m/Y') }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500">Livraison prévue</p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $order->expected_date ? $order->expected_date->format('d/m/Y') : '—' }}
                    </p>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500">Date réception</p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $order->received_date ? $order->received_date->format('d/m/Y') : '—' }}
                    </p>
                </div>
            </div>

            @if($order->notes)
            <div class="mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                <p class="text-xs text-gray-500 mb-1">Notes</p>
                <p class="text-sm text-gray-700">{{ $order->notes }}</p>
            </div>
            @endif
        </div>

        {{-- PRODUITS --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="text-base font-semibold text-gray-800">📦 Produits commandés</h3>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Produit</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600">Qté commandée</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600">Qté reçue</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600">Prix unitaire</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600">Sous-total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($order->details as $detail)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $detail->product->name }}</td>
                        <td class="px-4 py-3 text-center text-gray-700">{{ $detail->quantity_ordered }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                                {{ $detail->quantity_received >= $detail->quantity_ordered ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $detail->quantity_received }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right text-gray-700">
                            {{ number_format($detail->unit_price, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-800">
                            {{ number_format($detail->subtotal, 0, ',', ' ') }} FCFA
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-yellow-50">
                    <tr>
                        <td colspan="4" class="px-4 py-3 text-right font-bold text-gray-800">TOTAL</td>
                        <td class="px-4 py-3 text-right font-bold text-yellow-600 text-lg">
                            {{ number_format($order->total_amount, 0, ',', ' ') }} FCFA
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- ACTIONS --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Actions disponibles</h3>
            <div class="flex flex-wrap gap-3">

                @if($order->status === 'en_attente')
                <form method="POST" action="{{ route('admin.orders.confirm', $order) }}">
                    @csrf
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-bold px-4 py-2 rounded-lg text-sm transition">
                        ✅ Confirmer la commande
                    </button>
                </form>
                @endif

                @if($order->status === 'confirmee')
                <form method="POST" action="{{ route('admin.orders.receive', $order) }}"
                    onsubmit="return confirm('Confirmer la réception ? Le stock sera mis à jour automatiquement.')">
                    @csrf
                    <button type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white font-bold px-4 py-2 rounded-lg text-sm transition">
                        📦 Marquer comme reçue
                    </button>
                </form>
                @endif

                @if(!in_array($order->status, ['recue', 'annulee']))
                <form method="POST" action="{{ route('admin.orders.cancel', $order) }}"
                    onsubmit="return confirm('Annuler cette commande ?')">
                    @csrf
                    <button type="submit"
                        class="bg-red-100 text-red-700 hover:bg-red-200 font-bold px-4 py-2 rounded-lg text-sm transition">
                        ❌ Annuler
                    </button>
                </form>
                @endif

                <a href="{{ route('admin.orders.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-4 py-2 rounded-lg text-sm transition">
                    ← Retour à la liste
                </a>
            </div>
        </div>

    </div>

@endsection