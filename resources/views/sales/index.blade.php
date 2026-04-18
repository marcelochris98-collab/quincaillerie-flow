@extends('layouts.app')

@section('title', 'Ventes')
@section('page-title', 'Historique des Ventes')

@section('content')

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg border border-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="mb-4 flex justify-between items-center">
        <div>
            <span class="text-sm text-gray-500">Total : </span>
            <span class="font-bold text-gray-800">{{ $sales->count() }} vente(s)</span>
            <span class="ml-3 text-sm text-gray-500">CA total : </span>
            <span class="font-bold text-yellow-600">{{ number_format($sales->sum('total_amount'), 0, ',', ' ') }} FCFA</span>
        </div>
        <a href="{{ route('sales.create') }}"
            class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg text-sm transition">
            + Nouvelle vente
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        @if($sales->isEmpty())
            <div class="text-center text-gray-400 py-8">
                <p class="text-sm">Aucune vente enregistrée.</p>
                <a href="{{ route('sales.create') }}" class="mt-3 inline-block bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm">
                    Enregistrer la première vente
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-left">
                            <th class="px-4 py-2">#</th>
                            <th class="px-4 py-2">Date</th>
                            <th class="px-4 py-2">Caissier</th>
                            <th class="px-4 py-2">Client</th>
                            <th class="px-4 py-2">Articles</th>
                            <th class="px-4 py-2">Total</th>
                            <th class="px-4 py-2">Paiement</th>
                            <th class="px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($sales as $sale)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-gray-500 text-xs">#{{ $sale->id }}</td>
                            <td class="px-4 py-3 text-gray-600 text-xs">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $sale->user->name }}</td>
                            <td class="px-4 py-3">
                                @if($sale->client)
                                    <span class="text-yellow-600">⭐ {{ $sale->client->name }}</span>
                                @else
                                    <span class="text-gray-400">Passager</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $sale->details->count() }} article(s)</td>
                            <td class="px-4 py-3 font-bold text-gray-800">{{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA</td>
                            <td class="px-4 py-3">
                                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">
                                    {{ $sale->payment_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2 items-center">
                                    <a href="{{ route('sales.receipt', $sale) }}"
                                        class="text-xs bg-green-100 text-green-700 hover:bg-green-200 px-3 py-1.5 rounded-lg transition">
                                        🧾 Reçu
                                    </a>
                                    @if(Auth::user()->isAdmin())
                                        <a href="{{ route('admin.sale_returns.create', $sale) }}"
                                            class="text-xs bg-orange-100 hover:bg-orange-200 text-orange-700 font-medium px-3 py-1.5 rounded-lg transition">
                                            🔄 Retour
                                        </a>
                                        <form method="POST" action="{{ route('sales.destroy', $sale) }}"
                                            onsubmit="return confirm('Annuler cette vente ? Le stock sera restauré.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1.5 rounded-lg transition">
                                                ❌ Annuler
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $sales->links() }}
            </div>
        @endif
    </div>

@endsection