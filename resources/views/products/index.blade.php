@extends('layouts.app')

@section('title', 'Matériel')
@section('page-title', 'Gestion du Matériel')

@section('content')

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg border border-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 rounded-lg border border-red-200">
            ❌ {{ session('error') }}
        </div>
    @endif

    {{-- FORMULAIRE AJOUT --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Ajouter un produit</h2>
        <form method="POST" action="{{ route('admin.products.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        placeholder="Ex: Tuyau PVC 50mm"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Référence <span class="text-red-500">*</span></label>
                    <input type="text" name="reference" value="{{ old('reference') }}"
                        placeholder="Ex: PLB-001"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    @error('reference') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie <span class="text-red-500">*</span></label>
                    <select name="category_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option value="">-- Choisir --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fournisseur</label>
                    <select name="supplier_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option value="">-- Aucun --</option>
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>
                                {{ $sup->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prix d'achat (FCFA) <span class="text-red-500">*</span></label>
                    <input type="number" name="price_buy" value="{{ old('price_buy') }}"
                        placeholder="0" min="0" step="1"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    @error('price_buy') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prix de vente (FCFA) <span class="text-red-500">*</span></label>
                    <input type="number" name="price_sell" value="{{ old('price_sell') }}"
                        placeholder="0" min="0" step="1"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    @error('price_sell') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantité en stock <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity" value="{{ old('quantity', 0) }}"
                        min="0"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    @error('quantity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Seuil d'alerte <span class="text-red-500">*</span></label>
                    <input type="number" name="alert_threshold" value="{{ old('alert_threshold', 5) }}"
                        min="0"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    @error('alert_threshold') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

            </div>
            <div class="mt-4">
                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-6 rounded-lg transition">
                    + Ajouter le produit
                </button>
            </div>
        </form>
    </div>

    {{-- FILTRES --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Nom ou référence..."
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                <select name="category_id"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="">Toutes</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                class="bg-gray-700 hover:bg-gray-800 text-white font-semibold py-2 px-4 rounded-lg text-sm transition">
                🔍 Filtrer
            </button>
            <a href="{{ route('admin.products.index') }}"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 px-4 rounded-lg text-sm transition">
                Réinitialiser
            </a>
        </form>
    </div>

    {{-- LISTE --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">
            Catalogue produits
            <span class="ml-2 text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">
                {{ $products->count() }} produit(s)
            </span>
        </h2>

        @if($products->isEmpty())
            <div class="text-center text-gray-400 py-8">
                <p class="text-sm">Aucun produit enregistré.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-left">
                            <th class="px-4 py-2">Réf.</th>
                            <th class="px-4 py-2">Nom</th>
                            <th class="px-4 py-2">Catégorie</th>
                            <th class="px-4 py-2">Fournisseur</th>
                            <th class="px-4 py-2">Prix achat</th>
                            <th class="px-4 py-2">Prix vente</th>
                            <th class="px-4 py-2">Stock</th>
                            <th class="px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($products as $product)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $product->reference }}</td>
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $product->name }}</td>
                            <td class="px-4 py-3">
                                <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">
                                    {{ $product->category->name }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $product->supplier?->name ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ number_format($product->price_buy, 0, ',', ' ') }} FCFA</td>
                            <td class="px-4 py-3 font-medium text-gray-800">{{ number_format($product->price_sell, 0, ',', ' ') }} FCFA</td>
                            <td class="px-4 py-3">
                                @if($product->isLowStock())
                                    <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded-full">
                                        ⚠️ {{ $product->quantity }}
                                    </span>
                                @else
                                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">
                                        ✅ {{ $product->quantity }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <button onclick="openEdit(
                                        {{ $product->id }},
                                        '{{ addslashes($product->name) }}',
                                        '{{ $product->reference }}',
                                        {{ $product->category_id }},
                                        {{ $product->supplier_id ?? 'null' }},
                                        {{ $product->price_buy }},
                                        {{ $product->price_sell }},
                                        {{ $product->quantity }},
                                        {{ $product->alert_threshold }}
                                    )"
                                        class="text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1 rounded-lg transition">
                                        Modifier
                                    </button>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                        onsubmit="return confirm('Supprimer ce produit ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1 rounded-lg transition">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- MODAL MODIFIER --}}
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-2xl">
            <h3 class="text-base font-semibold text-gray-800 mb-4">Modifier le produit</h3>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                        <input type="text" name="name" id="editName"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Référence</label>
                        <input type="text" name="reference" id="editReference"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                        <select name="category_id" id="editCategory"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fournisseur</label>
                        <select name="supplier_id" id="editSupplier"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                            <option value="">-- Aucun --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Prix d'achat (FCFA)</label>
                        <input type="number" name="price_buy" id="editPriceBuy" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Prix de vente (FCFA)</label>
                        <input type="number" name="price_sell" id="editPriceSell" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantité</label>
                        <input type="number" name="quantity" id="editQuantity" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Seuil d'alerte</label>
                        <input type="number" name="alert_threshold" id="editThreshold" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>
                </div>
                <div class="flex gap-3 mt-4">
                    <button type="submit"
                        class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 rounded-lg transition">
                        Enregistrer
                    </button>
                    <button type="button" onclick="closeEdit()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 rounded-lg transition">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEdit(id, name, reference, categoryId, supplierId, priceBuy, priceSell, quantity, threshold) {
            document.getElementById('editName').value = name;
            document.getElementById('editReference').value = reference;
            document.getElementById('editCategory').value = categoryId;
            document.getElementById('editSupplier').value = supplierId ?? '';
            document.getElementById('editPriceBuy').value = priceBuy;
            document.getElementById('editPriceSell').value = priceSell;
            document.getElementById('editQuantity').value = quantity;
            document.getElementById('editThreshold').value = threshold;
            document.getElementById('editForm').action = '/admin/products/' + id;
            document.getElementById('editModal').classList.remove('hidden');
        }
        function closeEdit() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>

@endsection