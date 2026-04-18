@extends('layouts.app')

@section('title', 'Retour produit')
@section('page-title', 'Retour / Remboursement')

@section('content')

@if($errors->has('metier'))
    <div class="bg-red-50 border border-red-200 rounded-2xl p-4 mb-5">
        <p class="text-sm font-bold text-red-700 mb-2">⚠️ Erreurs détectées :</p>
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->get('metier') as $error)
                <li class="text-sm text-red-600">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- INFO VENTE --}}
<div class="bg-white rounded-2xl shadow-sm p-5 mb-5 border border-slate-100">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-sm font-bold text-slate-800">📋 Vente #{{ $sale->id }}</h2>
        <span class="text-xs text-slate-400">{{ $sale->created_at->format('d/m/Y H:i') }}</span>
    </div>
    <div class="grid grid-cols-3 gap-4 text-sm">
        <div>
            <p class="text-xs text-slate-400">Client</p>
            <p class="font-medium text-slate-700">{{ $sale->client?->name ?? 'Passager' }}</p>
        </div>
        <div>
            <p class="text-xs text-slate-400">Total vente</p>
            <p class="font-bold text-slate-800">{{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA</p>
        </div>
        <div>
            <p class="text-xs text-slate-400">Mode paiement</p>
            <p class="font-medium text-slate-700">{{ ucfirst(str_replace('_', ' ', $sale->payment_mode)) }}</p>
        </div>
    </div>
</div>

{{-- FORMULAIRE RETOUR --}}
<form method="POST" action="{{ route('admin.sale_returns.store', $sale) }}">
    @csrf

    <div class="bg-white rounded-2xl shadow-sm p-5 mb-5 border border-slate-100">
        <h2 class="text-sm font-bold text-slate-800 mb-4">⚙️ Type de retour</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Type <span class="text-red-500">*</span></label>
                <select name="type" required
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="">-- Choisir --</option>
                    <option value="remboursement" {{ old('type') == 'remboursement' ? 'selected' : '' }}>
                        💰 Remboursement (argent rendu)
                    </option>
                    <option value="echange" {{ old('type') == 'echange' ? 'selected' : '' }}>
                        🔄 Échange (produit remplacé)
                    </option>
                </select>
                @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Motif du retour</label>
                <input type="text" name="reason" value="{{ old('reason') }}"
                    placeholder="Ex: Produit défectueux, mauvaise taille..."
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>
        </div>
    </div>

    {{-- ARTICLES À RETOURNER --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-slate-100 mb-5">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="text-sm font-bold text-slate-800">📦 Articles à retourner</h2>
            <p class="text-xs text-slate-400 mt-1">Indiquez la quantité à retourner pour chaque article (0 = pas de retour)</p>
        </div>

        @error('items') <p class="text-red-500 text-xs px-5 py-2">{{ $message }}</p> @enderror

        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Produit</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Qté vendue</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Prix unitaire</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Déjà retourné</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Qté à retourner</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">Remboursement</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($sale->details as $detail)
                @php
                    $dejaRetourne = \App\Models\SaleReturnDetail::whereHas('saleReturn', function($q) use ($sale) {
                        $q->where('sale_id', $sale->id);
                    })->where('product_id', $detail->product_id)->sum('quantity_returned');
                    $maxRetournable = $detail->quantity - $dejaRetourne;
                @endphp
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-800">{{ $detail->product->name }}</p>
                        <p class="text-xs text-slate-400">{{ $detail->product->reference }}</p>
                    </td>
                    <td class="px-4 py-3 text-center text-slate-600">{{ $detail->quantity }}</td>
                    <td class="px-4 py-3 text-center text-slate-600">
                        {{ number_format($detail->unit_price, 0, ',', ' ') }} FCFA
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($dejaRetourne > 0)
                            <span class="px-2 py-1 bg-orange-100 text-orange-700 rounded-lg text-xs font-semibold">
                                {{ $dejaRetourne }}
                            </span>
                        @else
                            <span class="text-slate-300">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($maxRetournable > 0)
                            <input type="number"
                                name="items[{{ $detail->id }}][quantity_returned]"
                                value="{{ old("items.{$detail->id}.quantity_returned", 0) }}"
                                min="0" max="{{ $maxRetournable }}"
                                class="w-20 text-center px-2 py-1 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 qty-input"
                                data-price="{{ $detail->unit_price }}">
                            <p class="text-xs text-slate-400 mt-1">max {{ $maxRetournable }}</p>
                        @else
                            <span class="text-xs text-slate-400">Tout retourné</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right font-medium text-slate-700 refund-cell">
                        0 FCFA
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50 border-t border-slate-200">
                <tr>
                    <td colspan="5" class="px-4 py-3 text-right text-sm font-bold text-slate-700">
                        Total remboursement :
                    </td>
                    <td class="px-4 py-3 text-right font-bold text-yellow-600 text-base" id="total-refund">
                        0 FCFA
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="flex gap-3">
        <button type="submit"
            class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition">
            ✅ Confirmer le retour
        </button>
        <a href="{{ route('sales.index') }}"
            class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-2.5 rounded-xl text-sm transition">
            Annuler
        </a>
    </div>
</form>

@push('scripts')
<script>
    // Calcul dynamique du remboursement
    document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('input', updateTotals);
    });

    function updateTotals() {
        let total = 0;
        document.querySelectorAll('.qty-input').forEach((input, i) => {
            const qty   = parseInt(input.value) || 0;
            const price = parseFloat(input.dataset.price) || 0;
            const sub   = qty * price;
            total += sub;
            const cells = document.querySelectorAll('.refund-cell');
            if (cells[i]) {
                cells[i].textContent = sub.toLocaleString('fr-FR') + ' FCFA';
            }
        });
        document.getElementById('total-refund').textContent =
            total.toLocaleString('fr-FR') + ' FCFA';
    }
</script>
@endpush

@endsection