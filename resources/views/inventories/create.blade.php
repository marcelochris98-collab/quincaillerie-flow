@extends('layouts.app')

@section('title', 'Nouvel Inventaire')
@section('page-title', 'Nouvel Inventaire Physique')

@section('content')

<form method="POST" action="{{ route('admin.inventories.store') }}">
    @csrf

    {{-- Notes --}}
    <div class="bg-white rounded-2xl shadow-sm p-5 mb-5 border border-slate-100">
        <h2 class="text-sm font-bold text-slate-800 mb-4">📋 Informations</h2>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Notes / Observations</label>
            <textarea name="notes" rows="2" placeholder="Ex: Inventaire mensuel, contrôle surprise..."
                class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">{{ old('notes') }}</textarea>
        </div>
    </div>

    {{-- Tableau produits --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-5">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-800">📦 Comptage des produits</h2>
            <div class="relative">
                <input type="text" id="searchProduct" placeholder="Rechercher un produit..."
                    class="px-3 py-1.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 w-56">
            </div>
        </div>

        @error('items')
            <p class="text-red-500 text-xs px-5 py-2">{{ $message }}</p>
        @enderror

        <table class="w-full text-sm" id="productsTable">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Produit</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Catégorie</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Stock théorique</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Stock réel compté <span class="text-red-500">*</span></th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Écart</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($products as $product)
                <tr class="hover:bg-slate-50 product-row">
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-800 product-name">{{ $product->name }}</p>
                        <p class="text-xs text-slate-400">{{ $product->reference }}</p>
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $product->category->name }}</td>
                    <td class="px-4 py-3 text-center font-bold text-slate-700">{{ $product->quantity }}</td>
                    <td class="px-4 py-3 text-center">
                        <input type="number"
                            name="items[{{ $product->id }}][real_quantity]"
                            value="{{ old("items.{$product->id}.real_quantity", $product->quantity) }}"
                            min="0"
                            class="w-24 text-center px-2 py-1.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 real-qty"
                            data-theoretical="{{ $product->quantity }}">
                    </td>
                    <td class="px-4 py-3 text-center font-bold gap-cell text-slate-400">0</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex gap-3">
        <button type="submit"
            class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition">
            💾 Enregistrer l'inventaire
        </button>
        <a href="{{ route('admin.inventories.index') }}"
            class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-2.5 rounded-xl text-sm transition">
            Annuler
        </a>
    </div>
</form>

@push('scripts')
<script>
    // Calcul écart en temps réel
    document.querySelectorAll('.real-qty').forEach(input => {
        input.addEventListener('input', function() {
            const theoretical = parseInt(this.dataset.theoretical) || 0;
            const real = parseInt(this.value) || 0;
            const gap = real - theoretical;
            const cell = this.closest('tr').querySelector('.gap-cell');
            cell.textContent = gap > 0 ? '+' + gap : gap;
            cell.className = 'px-4 py-3 text-center font-bold gap-cell ' +
                (gap > 0 ? 'text-green-600' : (gap < 0 ? 'text-red-600' : 'text-slate-400'));
        });
    });

    // Recherche produit
    document.getElementById('searchProduct').addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.product-row').forEach(row => {
            const name = row.querySelector('.product-name').textContent.toLowerCase();
            row.style.display = name.includes(query) ? '' : 'none';
        });
    });
</script>
@endpush

@endsection