@extends('layouts.app')

@section('title', 'Paramètres')
@section('page-title', 'Paramètres Système')

@section('content')

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg border border-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- COLONNE GAUCHE : Logo --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="text-base font-semibold text-gray-800 mb-4">🖼️ Logo de la boutique</h2>

                    {{-- Aperçu logo --}}
                    <div class="flex justify-center mb-4">
                        @if($settings->logo)
                            <img src="{{ asset('storage/' . $settings->logo) }}"
                                alt="Logo" id="logoPreview"
                                class="w-32 h-32 object-contain rounded-xl border border-gray-200 p-2">
                        @else
                            <div id="logoPlaceholder"
                                class="w-32 h-32 rounded-xl border-2 border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400">
                                <span class="text-4xl">🔧</span>
                                <span class="text-xs mt-1">Aucun logo</span>
                            </div>
                            <img src="" alt="Logo" id="logoPreview" class="w-32 h-32 object-contain rounded-xl border border-gray-200 p-2 hidden">
                        @endif
                    </div>

                    {{-- Upload --}}
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Changer le logo
                        </label>
                        <input type="file" name="logo" id="logoInput"
                            accept="image/png,image/jpg,image/jpeg"
                            onchange="previewLogo(this)"
                            class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-yellow-100 file:text-yellow-700 hover:file:bg-yellow-200">
                        <p class="text-xs text-gray-400 mt-1">PNG, JPG — max 2 Mo</p>
                    </div>

                    {{-- Supprimer logo --}}
                    @if($settings->logo)
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="remove_logo" id="remove_logo" value="1"
                            class="w-4 h-4 text-red-500 rounded">
                        <label for="remove_logo" class="text-xs text-red-500 cursor-pointer">
                            Supprimer le logo actuel
                        </label>
                    </div>
                    @endif
                </div>

                {{-- Infos version --}}
                <div class="bg-white rounded-xl shadow-sm p-5 mt-4">
                    <h2 class="text-base font-semibold text-gray-800 mb-3">ℹ️ Informations système</h2>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Application</span>
                            <span class="font-medium text-gray-800">MetalCore</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Version</span>
                            <span class="font-medium text-gray-800">1.0.0</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Framework</span>
                            <span class="font-medium text-gray-800">Laravel {{ app()->version() }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">PHP</span>
                            <span class="font-medium text-gray-800">{{ PHP_VERSION }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Développeur</span>
                            <span class="font-medium text-gray-800">Chris</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- COLONNE DROITE : Formulaire --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Infos boutique --}}
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="text-base font-semibold text-gray-800 mb-4">🏪 Informations de la boutique</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        {{-- Nom boutique --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nom de la boutique <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="shop_name"
                                value="{{ old('shop_name', $settings->shop_name) }}"
                                placeholder="Ex: Quincaillerie Charismatique"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('shop_name') border-red-400 @enderror">
                            @error('shop_name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Téléphone --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Téléphone
                            </label>
                            <input type="text" name="phone"
                                value="{{ old('phone', $settings->phone) }}"
                                placeholder="Ex: +237 6XX XXX XXX"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        </div>

                        {{-- Monnaie --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Monnaie <span class="text-red-500">*</span>
                            </label>
                            <select name="currency"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                                <option value="FCFA" {{ $settings->currency == 'FCFA' ? 'selected' : '' }}>FCFA — Franc CFA</option>
                                <option value="XAF"  {{ $settings->currency == 'XAF'  ? 'selected' : '' }}>XAF — Franc CFA (ISO)</option>
                                <option value="EUR"  {{ $settings->currency == 'EUR'  ? 'selected' : '' }}>EUR — Euro</option>
                                <option value="USD"  {{ $settings->currency == 'USD'  ? 'selected' : '' }}>USD — Dollar US</option>
                            </select>
                        </div>

                        {{-- Adresse --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Adresse
                            </label>
                            <textarea name="address" rows="2"
                                placeholder="Ex: Rue de la Paix, Akwa, Douala"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 resize-none">{{ old('address', $settings->address) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Paramètres financiers --}}
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="text-base font-semibold text-gray-800 mb-4">💰 Paramètres financiers</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        {{-- Taux TVA --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Taux de TVA (%)
                            </label>
                            <div class="relative">
                                <input type="number" name="tax_rate" min="0" max="100" step="0.1"
                                    value="{{ old('tax_rate', $settings->tax_rate) }}"
                                    placeholder="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('tax_rate') border-red-400 @enderror">
                                <span class="absolute right-3 top-2 text-gray-400 text-sm">%</span>
                            </div>
                            @error('tax_rate')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-400 mt-1">Mettre 0 si pas de TVA appliquée</p>
                        </div>

                        {{-- Aperçu monnaie --}}
                        <div class="bg-gray-50 rounded-lg p-4 flex flex-col justify-center">
                            <p class="text-xs text-gray-500 mb-1">Aperçu du format prix</p>
                            <p class="text-lg font-bold text-gray-800">
                                25 000 <span id="currencyPreview">{{ $settings->currency }}</span>
                            </p>
                            <p class="text-xs text-gray-400 mt-1">Ainsi s'afficheront les prix</p>
                        </div>
                    </div>
                </div>

                {{-- Bouton sauvegarder --}}
                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2.5 px-8 rounded-lg transition">
                        💾 Sauvegarder les paramètres
                    </button>
                </div>
            </div>
        </div>
    </form>

<script>
    function previewLogo(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('logoPreview');
                const placeholder = document.getElementById('logoPlaceholder');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Mise à jour aperçu monnaie
    document.querySelector('select[name="currency"]').addEventListener('change', function() {
        document.getElementById('currencyPreview').textContent = this.value;
    });
</script>

@endsection