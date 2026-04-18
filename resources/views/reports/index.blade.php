@extends('layouts.app')

@section('title', 'Rapports')
@section('page-title', 'Exports & Rapports PDF')

@section('content')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Export Ventes --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-xl">🧾</div>
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Rapport des Ventes</h2>
                    <p class="text-xs text-gray-500">Exporter les ventes par période</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.reports.ventes') }}">
                @csrf

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Date début</label>
                        <input type="date" name="date_debut"
                            value="{{ old('date_debut', now()->startOfMonth()->format('Y-m-d')) }}"
                            max="{{ now()->format('Y-m-d') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('date_debut') border-red-400 @enderror">
                        @error('date_debut')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Date fin</label>
                        <input type="date" name="date_fin"
                            value="{{ old('date_fin', now()->format('Y-m-d')) }}"
                            max="{{ now()->format('Y-m-d') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('date_fin') border-red-400 @enderror">
                        @error('date_fin')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Raccourcis --}}
                <div class="flex gap-2 mb-4 flex-wrap">
                    <button type="button" onclick="setDates('today')"
                        class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 py-1 rounded-lg transition">
                        Aujourd'hui
                    </button>
                    <button type="button" onclick="setDates('week')"
                        class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 py-1 rounded-lg transition">
                        Cette semaine
                    </button>
                    <button type="button" onclick="setDates('month')"
                        class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 py-1 rounded-lg transition">
                        Ce mois
                    </button>
                </div>

                <button type="submit"
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2.5 rounded-lg transition text-sm">
                    📥 Télécharger le rapport PDF
                </button>
            </form>
        </div>

        {{-- Export Stock --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center text-xl">📦</div>
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Rapport de Stock</h2>
                    <p class="text-xs text-gray-500">État complet du stock à aujourd'hui</p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-lg p-4 mb-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Produits référencés</span>
                    <span class="font-bold text-gray-800">{{ \App\Models\Product::count() }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Alertes stock bas</span>
                    <span class="font-bold text-red-600">
                        {{ \App\Models\Product::whereColumn('quantity', '<=', 'alert_threshold')->count() }}
                    </span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Généré le</span>
                    <span class="font-medium text-gray-800">{{ now()->format('d/m/Y à H:i') }}</span>
                </div>
            </div>

            <a href="{{ route('admin.reports.stock') }}"
                class="block w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2.5 rounded-lg transition text-sm text-center">
                📥 Télécharger le rapport PDF
            </a>
        </div>
    </div>

<script>
    function setDates(period) {
        const today = new Date();
        const fmt = d => d.toISOString().split('T')[0];
        let debut, fin = fmt(today);

        if (period === 'today') {
            debut = fin;
        } else if (period === 'week') {
            const d = new Date(today);
            d.setDate(d.getDate() - d.getDay() + 1);
            debut = fmt(d);
        } else if (period === 'month') {
            debut = fmt(new Date(today.getFullYear(), today.getMonth(), 1));
        }

        document.querySelector('input[name="date_debut"]').value = debut;
        document.querySelector('input[name="date_fin"]').value = fin;
    }
</script>

@endsection