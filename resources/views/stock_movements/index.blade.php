@extends('layouts.app')

@section('title', 'Mouvements de Stock')
@section('page-title', 'Mouvements de Stock')

@section('content')

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg border border-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- COLONNE GAUCHE : Formulaire ajout --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="text-base font-semibold text-gray-800 mb-4">➕ Nouveau Mouvement</h2>

                <form method="POST" action="{{ route('admin.stock_movements.store') }}">
                    @csrf

                    {{-- Produit --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Produit <span class="text-red-500">*</span>
                        </label>
                        <select name="product_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('product_id') border-red-400 @enderror">
                            <option value="">-- Sélectionner --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Stock: {{ $product->quantity }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Type --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Type <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="type-btn flex flex-col items-center gap-1 border-2 border-gray-200 rounded-lg p-2 cursor-pointer hover:border-green-400 transition">
                                <input type="radio" name="type" value="entree" class="hidden" onchange="selectType(this)" {{ old('type') == 'entree' ? 'checked' : '' }}>
                                <span class="text-xl">📥</span>
                                <span class="text-xs font-medium text-gray-700">Entrée</span>
                            </label>
                            <label class="type-btn flex flex-col items-center gap-1 border-2 border-gray-200 rounded-lg p-2 cursor-pointer hover:border-blue-400 transition">
                                <input type="radio" name="type" value="sortie" class="hidden" onchange="selectType(this)" {{ old('type') == 'sortie' ? 'checked' : '' }}>
                                <span class="text-xl">📤</span>
                                <span class="text-xs font-medium text-gray-700">Sortie</span>
                            </label>
                            <label class="type-btn flex flex-col items-center gap-1 border-2 border-gray-200 rounded-lg p-2 cursor-pointer hover:border-red-400 transition">
                                <input type="radio" name="type" value="casse" class="hidden" onchange="selectType(this)" {{ old('type') == 'casse' ? 'checked' : '' }}>
                                <span class="text-xl">💔</span>
                                <span class="text-xs font-medium text-gray-700">Casse</span>
                            </label>
                        </div>
                        @error('type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Quantité --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Quantité <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="quantity" min="1"
                            value="{{ old('quantity') }}"
                            placeholder="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('quantity') border-red-400 @enderror">
                        @error('quantity')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Motif --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Motif <span class="text-gray-400 text-xs">(optionnel)</span>
                        </label>
                        <textarea name="reason" rows="2"
                            placeholder="Ex: Réapprovisionnement fournisseur, Produit endommagé..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 resize-none">{{ old('reason') }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 rounded-lg transition text-sm">
                        ✅ Enregistrer le mouvement
                    </button>
                </form>
            </div>

            {{-- Compteurs rapides --}}
            <div class="mt-4 grid grid-cols-3 gap-3">
                <div class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
                    <p class="text-lg font-bold text-green-700">
                        {{ $movements->where('type', 'entree')->count() }}
                    </p>
                    <p class="text-xs text-green-600">Entrées</p>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-center">
                    <p class="text-lg font-bold text-blue-700">
                        {{ $movements->where('type', 'sortie')->count() }}
                    </p>
                    <p class="text-xs text-blue-600">Sorties</p>
                </div>
                <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-center">
                    <p class="text-lg font-bold text-red-700">
                        {{ $movements->where('type', 'casse')->count() }}
                    </p>
                    <p class="text-xs text-red-600">Casses</p>
                </div>
            </div>
        </div>

        {{-- COLONNE DROITE : Historique --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm p-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <h2 class="text-base font-semibold text-gray-800">📋 Historique des Mouvements</h2>

                    {{-- Filtres --}}
                    <form method="GET" action="{{ route('admin.stock_movements.index') }}"
                        class="flex gap-2 flex-wrap">
                        <select name="type" onchange="this.form.submit()"
                            class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-yellow-400">
                            <option value="">Tous les types</option>
                            <option value="entree" {{ request('type') == 'entree' ? 'selected' : '' }}>📥 Entrées</option>
                            <option value="sortie" {{ request('type') == 'sortie' ? 'selected' : '' }}>📤 Sorties</option>
                            <option value="casse"  {{ request('type') == 'casse'  ? 'selected' : '' }}>💔 Casses</option>
                        </select>
                        <select name="product_id" onchange="this.form.submit()"
                            class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-yellow-400">
                            <option value="">Tous les produits</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                        @if(request('type') || request('product_id'))
                            <a href="{{ route('admin.stock_movements.index') }}"
                                class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg text-xs transition">
                                ✕ Réinitialiser
                            </a>
                        @endif
                    </form>
                </div>

                @if($movements->isEmpty())
                    <div class="text-center text-gray-400 py-10">
                        <p class="text-3xl mb-2">📦</p>
                        <p class="text-sm">Aucun mouvement enregistré.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 text-gray-600 text-left">
                                    <th class="px-3 py-2">Date</th>
                                    <th class="px-3 py-2">Produit</th>
                                    <th class="px-3 py-2">Type</th>
                                    <th class="px-3 py-2 text-center">Quantité</th>
                                    <th class="px-3 py-2">Motif</th>
                                    <th class="px-3 py-2">Par</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($movements as $movement)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-3 py-2 text-gray-500 text-xs whitespace-nowrap">
                                        {{ $movement->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-3 py-2">
                                        <p class="font-medium text-gray-800 text-xs">{{ $movement->product->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $movement->product->reference }}</p>
                                    </td>
                                    <td class="px-3 py-2">
                                        @php
                                            $colors = [
                                                'entree' => 'bg-green-100 text-green-700',
                                                'sortie' => 'bg-blue-100 text-blue-700',
                                                'casse'  => 'bg-red-100 text-red-700',
                                            ];
                                        @endphp
                                        <span class="text-xs px-2 py-1 rounded-full font-medium {{ $colors[$movement->type] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $movement->type_label }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <span class="font-bold
                                            {{ $movement->type == 'entree' ? 'text-green-600' : ($movement->type == 'sortie' ? 'text-blue-600' : 'text-red-600') }}">
                                            {{ $movement->type == 'entree' ? '+' : '-' }}{{ $movement->quantity }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-gray-500 text-xs">
                                        {{ $movement->reason ?? '—' }}
                                    </td>
                                    <td class="px-3 py-2 text-gray-600 text-xs">
                                        {{ $movement->user->name }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

<script>
    function selectType(el) {
        document.querySelectorAll('.type-btn').forEach(btn => {
            btn.classList.remove('border-green-500', 'border-blue-500', 'border-red-500', 'bg-green-50', 'bg-blue-50', 'bg-red-50');
            btn.classList.add('border-gray-200');
        });
        const colors = { entree: ['border-green-500', 'bg-green-50'], sortie: ['border-blue-500', 'bg-blue-50'], casse: ['border-red-500', 'bg-red-50'] };
        const label = el.closest('label');
        label.classList.remove('border-gray-200');
        label.classList.add(...colors[el.value]);
    }
</script>

@endsection