@extends('layouts.app')

@section('title', 'Nouvelle Vente')
@section('page-title', 'Point de Vente')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- COLONNE GAUCHE : Sélection produits --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Recherche produit --}}
        <div class="bg-white rounded-xl shadow-sm p-4">
            <h2 class="text-base font-semibold text-gray-800 mb-3">🔍 Rechercher un produit</h2>
            <input type="text" id="searchProduct"
                placeholder="Tapez le nom ou la référence..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
        </div>

        {{-- Liste des produits --}}
        <div class="bg-white rounded-xl shadow-sm p-4">
            <h2 class="text-base font-semibold text-gray-800 mb-3">📦 Produits disponibles</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-96 overflow-y-auto" id="productList">
                @foreach($products as $product)
                <div class="product-card border border-gray-200 rounded-lg p-3 hover:border-yellow-400 hover:bg-yellow-50 cursor-pointer transition"
                    data-id="{{ $product->id }}"
                    data-name="{{ $product->name }}"
                    data-price="{{ $product->price_sell }}"
                    data-stock="{{ $product->quantity }}"
                    data-ref="{{ $product->reference }}"
                    onclick="addToCart(this)">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">Réf: {{ $product->reference }}</p>
                            <p class="text-xs text-blue-600">{{ $product->category->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-yellow-600">{{ number_format($product->price_sell, 0, ',', ' ') }} F</p>
                            <p class="text-xs {{ $product->isLowStock() ? 'text-red-500' : 'text-green-600' }}">
                                Stock: {{ $product->quantity }}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- COLONNE DROITE : Panier + Paiement --}}
    <div class="space-y-4">

        {{-- Panier --}}
        <div class="bg-white rounded-xl shadow-sm p-4">
            <h2 class="text-base font-semibold text-gray-800 mb-3">🛒 Panier</h2>
            <div id="cartItems" class="space-y-2 max-h-64 overflow-y-auto mb-3">
                <p id="emptyCart" class="text-sm text-gray-400 text-center py-4">Panier vide</p>
            </div>
            <div class="border-t pt-3">
                <div class="flex justify-between items-center">
                    <span class="text-base font-bold text-gray-800">TOTAL</span>
                    <span id="totalAmount" class="text-xl font-bold text-yellow-600">0 FCFA</span>
                </div>
            </div>
        </div>

        {{-- Formulaire paiement --}}
        <div class="bg-white rounded-xl shadow-sm p-4">
            <h2 class="text-base font-semibold text-gray-800 mb-3">💳 Paiement</h2>
            <form method="POST" action="{{ route('sales.store') }}" id="saleForm">
                @csrf

                {{-- Items cachés --}}
                <div id="hiddenItems"></div>

                {{-- Client --}}
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Client</label>
                    <select name="client_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option value="">👤 Client passager</option>
                        @foreach($clients as $client)
                            @if($client->isFidele())
                            <option value="{{ $client->id }}">⭐ {{ $client->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                {{-- Mode de paiement --}}
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mode de paiement <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="payment-btn flex items-center gap-2 border-2 border-gray-200 rounded-lg p-2 cursor-pointer hover:border-yellow-400 transition">
                            <input type="radio" name="payment_mode" value="cash" class="hidden" onchange="selectPayment(this)">
                            <span class="text-lg">💵</span>
                            <span class="text-xs font-medium">Espèces</span>
                        </label>
                        <label class="payment-btn flex items-center gap-2 border-2 border-gray-200 rounded-lg p-2 cursor-pointer hover:border-yellow-400 transition">
                            <input type="radio" name="payment_mode" value="cheque" class="hidden" onchange="selectPayment(this)">
                            <span class="text-lg">🧾</span>
                            <span class="text-xs font-medium">Chèque</span>
                        </label>
                        <label class="payment-btn flex items-center gap-2 border-2 border-gray-200 rounded-lg p-2 cursor-pointer hover:border-yellow-400 transition">
                            <input type="radio" name="payment_mode" value="orange_money" class="hidden" onchange="selectPayment(this)">
                            <span class="text-lg">🟠</span>
                            <span class="text-xs font-medium">Orange Money</span>
                        </label>
                        <label class="payment-btn flex items-center gap-2 border-2 border-gray-200 rounded-lg p-2 cursor-pointer hover:border-yellow-400 transition">
                            <input type="radio" name="payment_mode" value="mtn_money" class="hidden" onchange="selectPayment(this)">
                            <span class="text-lg">🟡</span>
                            <span class="text-xs font-medium">MTN Money</span>
                        </label>
                    </div>
                </div>

                {{-- Montant reçu --}}
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Montant reçu (FCFA) <span class="text-red-500">*</span></label>
                    <input type="number" name="amount_paid" id="amountPaid" min="0"
                        placeholder="0"
                        oninput="calculateChange()"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                {{-- Monnaie à rendre --}}
                <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-green-700">Monnaie à rendre</span>
                        <span id="changeAmount" class="text-lg font-bold text-green-700">0 FCFA</span>
                    </div>
                </div>

                {{-- Bouton valider --}}
                <button type="submit" id="submitBtn"
                    class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 rounded-lg transition text-base disabled:opacity-50 disabled:cursor-not-allowed">
                    ✅ Valider la vente
                </button>

                @if(session('error'))
                    <div class="mt-3 px-3 py-2 bg-red-100 text-red-700 rounded-lg text-sm">
                        ❌ {{ session('error') }}
                    </div>
                @endif

            </form>
        </div>
    </div>
</div>

<script>
    let cart = [];

    // Recherche produit
    document.getElementById('searchProduct').addEventListener('input', function() {
        const search = this.value.toLowerCase();
        document.querySelectorAll('.product-card').forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const ref  = card.dataset.ref.toLowerCase();
            card.style.display = (name.includes(search) || ref.includes(search)) ? '' : 'none';
        });
    });

    function addToCart(el) {
        const id    = el.dataset.id;
        const name  = el.dataset.name;
        const price = parseFloat(el.dataset.price);
        const stock = parseInt(el.dataset.stock);

        const existing = cart.find(i => i.id === id);
        if (existing) {
            if (existing.qty >= stock) {
                alert('Stock insuffisant pour ' + name);
                return;
            }
            existing.qty++;
        } else {
            cart.push({ id, name, price, stock, qty: 1 });
        }
        renderCart();
    }

    function updateQty(id, delta) {
        const item = cart.find(i => i.id === id);
        if (!item) return;
        item.qty += delta;
        if (item.qty <= 0) cart = cart.filter(i => i.id !== id);
        renderCart();
    }

    function renderCart() {
        const container  = document.getElementById('cartItems');
        const emptyMsg   = document.getElementById('emptyCart');
        const hiddenDiv  = document.getElementById('hiddenItems');
        const totalEl    = document.getElementById('totalAmount');

        hiddenDiv.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            container.innerHTML = '<p id="emptyCart" class="text-sm text-gray-400 text-center py-4">Panier vide</p>';
            totalEl.textContent = '0 FCFA';
            calculateChange();
            return;
        }

        container.innerHTML = cart.map(item => `
            <div class="flex items-center justify-between bg-gray-50 rounded-lg p-2">
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-gray-800 truncate">${item.name}</p>
                    <p class="text-xs text-yellow-600">${formatNumber(item.price)} F × ${item.qty} = ${formatNumber(item.price * item.qty)} F</p>
                </div>
                <div class="flex items-center gap-1 ml-2">
                    <button type="button" onclick="updateQty('${item.id}', -1)"
                        class="w-6 h-6 bg-gray-200 hover:bg-red-200 rounded text-xs font-bold">−</button>
                    <span class="text-xs font-bold w-5 text-center">${item.qty}</span>
                    <button type="button" onclick="updateQty('${item.id}', 1)"
                        class="w-6 h-6 bg-gray-200 hover:bg-green-200 rounded text-xs font-bold">+</button>
                </div>
            </div>
        `).join('');

        cart.forEach((item, index) => {
            total += item.price * item.qty;
            hiddenDiv.innerHTML += `
                <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.qty}">
            `;
        });

        totalEl.textContent = formatNumber(total) + ' FCFA';
        calculateChange();
    }

    function calculateChange() {
        const totalText = document.getElementById('totalAmount').textContent;
        const total = parseFloat(totalText.replace(/\s/g, '').replace('FCFA', '')) || 0;
        const paid  = parseFloat(document.getElementById('amountPaid').value) || 0;
        const change = Math.max(0, paid - total);
        document.getElementById('changeAmount').textContent = formatNumber(change) + ' FCFA';
    }

    function selectPayment(el) {
        document.querySelectorAll('.payment-btn').forEach(btn => {
            btn.classList.remove('border-yellow-500', 'bg-yellow-50');
            btn.classList.add('border-gray-200');
        });
        el.closest('label').classList.add('border-yellow-500', 'bg-yellow-50');
        el.closest('label').classList.remove('border-gray-200');
    }

    function formatNumber(n) {
        return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    }

    // Validation avant soumission
    document.getElementById('saleForm').addEventListener('submit', function(e) {
        if (cart.length === 0) {
            e.preventDefault();
            alert('Le panier est vide !');
            return;
        }
        const paymentMode = document.querySelector('input[name="payment_mode"]:checked');
        if (!paymentMode) {
            e.preventDefault();
            alert('Choisissez un mode de paiement !');
            return;
        }
        const amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;
        if (amountPaid <= 0) {
            e.preventDefault();
            alert('Saisissez le montant reçu !');
        }
    });
</script>

@endsection