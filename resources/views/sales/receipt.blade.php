@extends('layouts.app')

@section('title', 'Reçu #' . $sale->id)
@section('page-title', 'Reçu de Vente')

@section('content')

<div class="max-w-lg mx-auto">

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg border border-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- REÇU --}}
    <div class="bg-white rounded-xl shadow-sm p-6" id="receipt">

        {{-- En-tête --}}
        <div class="text-center border-b pb-4 mb-4">
            <h1 class="text-xl font-bold text-gray-800">🔧 MetalCore</h1>
            <p class="text-sm text-gray-500 mt-1">Reçu de vente</p>
            <p class="text-xs text-gray-400">{{ $sale->created_at->format('d/m/Y à H:i') }}</p>
        </div>

        {{-- Infos vente --}}
        <div class="flex justify-between text-sm mb-4">
            <div>
                <p class="text-gray-500">N° Reçu</p>
                <p class="font-bold text-gray-800">#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="text-right">
                <p class="text-gray-500">Caissier</p>
                <p class="font-bold text-gray-800">{{ $sale->user->name }}</p>
            </div>
        </div>

        @if($sale->client)
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
            <p class="text-xs text-yellow-700">⭐ Client fidèle : <strong>{{ $sale->client->name }}</strong></p>
        </div>
        @endif

        {{-- Articles --}}
        <table class="w-full text-sm mb-4">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-left">
                    <th class="px-2 py-2">Article</th>
                    <th class="px-2 py-2 text-center">Qté</th>
                    <th class="px-2 py-2 text-right">P.U.</th>
                    <th class="px-2 py-2 text-right">Sous-total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($sale->details as $detail)
                <tr>
                    <td class="px-2 py-2 text-gray-800">{{ $detail->product->name }}</td>
                    <td class="px-2 py-2 text-center text-gray-600">{{ $detail->quantity }}</td>
                    <td class="px-2 py-2 text-right text-gray-600">{{ number_format($detail->unit_price, 0, ',', ' ') }}</td>
                    <td class="px-2 py-2 text-right font-medium text-gray-800">{{ number_format($detail->subtotal, 0, ',', ' ') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totaux --}}
        <div class="border-t pt-4 space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Sous-total</span>
                <span class="text-gray-800">{{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Mode de paiement</span>
                <span class="text-gray-800">{{ $sale->payment_label }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Montant reçu</span>
                <span class="text-gray-800">{{ number_format($sale->amount_paid, 0, ',', ' ') }} FCFA</span>
            </div>
            <div class="flex justify-between text-base font-bold border-t pt-2">
                <span class="text-gray-800">TOTAL</span>
                <span class="text-yellow-600">{{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA</span>
            </div>
            @if($sale->change_due > 0)
            <div class="flex justify-between text-sm bg-green-50 rounded-lg p-2">
                <span class="text-green-700 font-medium">Monnaie rendue</span>
                <span class="text-green-700 font-bold">{{ number_format($sale->change_due, 0, ',', ' ') }} FCFA</span>
            </div>
            @endif
        </div>

        {{-- Pied --}}
        <div class="text-center mt-6 pt-4 border-t">
            <p class="text-xs text-gray-400">Merci pour votre achat !</p>
            <p class="text-xs text-gray-400">Quincaillerie-Flow — Votre partenaire de confiance</p>
        </div>
    </div>

    {{-- Boutons --}}
    <div class="flex gap-3 mt-4">
        <button onclick="window.print()"
            class="flex-1 bg-gray-700 hover:bg-gray-800 text-white font-semibold py-2 rounded-lg transition">
            🖨️ Imprimer
        </button>
        <a href="{{ route('sales.create') }}"
            class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 rounded-lg transition text-center">
            + Nouvelle vente
        </a>
        <a href="{{ route('sales.index') }}"
            class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 rounded-lg transition text-center">
            Historique
        </a>
    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    #receipt, #receipt * { visibility: visible; }
    #receipt { position: absolute; left: 0; top: 0; width: 100%; }
}
</style>

@endsection