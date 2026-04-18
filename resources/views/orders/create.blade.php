@extends('layouts.app')

@section('title', 'Nouvelle Commande')
@section('page-title', 'Nouvelle Commande Fournisseur')

@section('content')

    <div class="max-w-4xl mx-auto">
        <form method="POST" action="{{ route('admin.orders.store') }}" id="orderForm">
            @csrf

            {{-- INFOS GÉNÉRALES --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-5">
                <h2 class="text-base font-semibold text-gray-800 mb-4">📋 Informations générales</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Fournisseur <span class="text-red-500">*</span>
                        </label>
                        <select name="supplier_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('supplier_id') border-red-400 @enderror">
                            <option value="">-- Choisir un fournisseur --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Date de commande <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="order_date" value="{{ old('order_date', date('Y-m-d')) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Date de livraison prévue
                        </label>
                        <input type="date" name="expected_date" value="{{ old('expected_date') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea name="notes" rows="2" placeholder="Remarques éventuelles..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- PRODUITS --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-semibold text-gray-800">📦 Produits à commander</h2>
                    <button type="button" onclick="addProduct()"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-bold px-3 py-1.5 rounded-lg transition">
                        ➕ Ajouter un produit
                    </button>
                </div>

                @error('products')
                    <p class="text-red-500 text-xs mb-3">{{ $message }}</p>
                @enderror

                <div id="productsContainer" class="space-y-3">
                    {{-- Ligne produit initiale --}}
                    <div class="product-row grid grid-cols-12 gap-2 items-end p-3 bg-gray-50 rounded-lg">
                        <div class="col-span-5">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Produit</label>
                            <select name="products[0][product_id]" onchange="fillPrice(this, 0)"
                                class="w-full px-2 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                                <option value="">-- Choisir --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price_buy }}">
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Quantité</label>
                            <input type="number" name="products[0][quantity]" min="1" value="1"
                                oninput="calculateTotal()"
                                class="w-full px-2 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        </div>
                        <div class="col-span-3">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Prix unitaire (FCFA)</label>
                            <input type="number" name="products[0][unit_price]" min="0" step="1" value="0"
                                oninput="calculateTotal()"
                                class="w-full px-2 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        </div>
                        <div class="col-span-2 flex justify-end">
                            <button type="button" onclick="removeProduct(this)"
                                class="bg-red-100 text-red-600 hover:bg-red-200 px-2 py-2 rounded-lg transition text-sm">
                                🗑️
                            </button>
                        </div>
                    </div>
                </div>

                {{-- TOTAL --}}
                <div class="mt-4 flex justify-end">
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl px-6 py-3 text-right">
                        <p class="text-xs text-gray-500">Total commande</p>
                        <p class="text-2xl font-bold text-yellow-600" id="grandTotal">0 FCFA</p>
                    </div>
                </div>
            </div>

            {{-- BOUTONS --}}
            <div class="flex gap-3 justify-end">
                <a href="{{ route('admin.orders.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-5 py-2.5 rounded-lg transition text-sm">
                    Annuler
                </a>
                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-6 py-2.5 rounded-lg transition text-sm">
                    📋 Créer la commande
                </button>
            </div>
        </form>
    </div>

<script>
let rowCount = 1;
const products = @json($products);

function addProduct() {
    const i = rowCount++;
    const options = products.map(p =>
        `<option value="${p.id}" data-price="${p.price_buy}">${p.name}</option>`
    ).join('');

    const row = `
    <div class="product-row grid grid-cols-12 gap-2 items-end p-3 bg-gray-50 rounded-lg">
        <div class="col-span-5">
            <label class="block text-xs font-medium text-gray-600 mb-1">Produit</label>
            <select name="products[${i}][product_id]" onchange="fillPrice(this, ${i})"
                class="w-full px-2 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                <option value="">-- Choisir --</option>
                ${options}
            </select>
        </div>
        <div class="col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Quantité</label>
            <input type="number" name="products[${i}][quantity]" min="1" value="1"
                oninput="calculateTotal()"
                class="w-full px-2 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
        </div>
        <div class="col-span-3">
            <label class="block text-xs font-medium text-gray-600 mb-1">Prix unitaire (FCFA)</label>
            <input type="number" name="products[${i}][unit_price]" min="0" step="1" value="0"
                oninput="calculateTotal()"
                class="w-full px-2 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
        </div>
        <div class="col-span-2 flex justify-end">
            <button type="button" onclick="removeProduct(this)"
                class="bg-red-100 text-red-600 hover:bg-red-200 px-2 py-2 rounded-lg transition text-sm">
                🗑️
            </button>
        </div>
    </div>`;
    document.getElementById('productsContainer').insertAdjacentHTML('beforeend', row);
}

function fillPrice(select, index) {
    const option = select.options[select.selectedIndex];
    const price = option.dataset.price || 0;
    const priceInput = select.closest('.product-row').querySelector('input[type="number"]:last-of-type');
    if (priceInput) priceInput.value = price;
    calculateTotal();
}

function removeProduct(btn) {
    const rows = document.querySelectorAll('.product-row');
    if (rows.length > 1) {
        btn.closest('.product-row').remove();
        calculateTotal();
    }
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.product-row').forEach(row => {
        const qty = parseFloat(row.querySelector('input[name*="quantity"]')?.value) || 0;
        const price = parseFloat(row.querySelector('input[name*="unit_price"]')?.value) || 0;
        total += qty * price;
    });
    document.getElementById('grandTotal').textContent =
        new Intl.NumberFormat('fr-FR').format(total) + ' FCFA';
}
</script>

@endsection