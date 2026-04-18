@extends('layouts.app')

@section('title', 'Commandes Fournisseurs')
@section('page-title', 'Commandes Fournisseurs')

@section('content')

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg border border-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if($errors->has('error'))
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 rounded-lg border border-red-200">
            ❌ {{ $errors->first('error') }}
        </div>
    @endif

    {{-- STATS --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @php
            $stats = [
                ['label' => 'En attente', 'count' => $orders->where('status', 'en_attente')->count(), 'color' => 'yellow', 'icon' => '⏳'],
                ['label' => 'Confirmées', 'count' => $orders->where('status', 'confirmee')->count(), 'color' => 'blue', 'icon' => '✅'],
                ['label' => 'Reçues', 'count' => $orders->where('status', 'recue')->count(), 'color' => 'green', 'icon' => '📦'],
                ['label' => 'Annulées', 'count' => $orders->where('status', 'annulee')->count(), 'color' => 'red', 'icon' => '❌'],
            ];
        @endphp
        @foreach($stats as $stat)
        <div class="bg-white rounded-xl shadow-sm p-4 text-center">
            <p class="text-2xl mb-1">{{ $stat['icon'] }}</p>
            <p class="text-2xl font-bold text-{{ $stat['color'] }}-600">{{ $stat['count'] }}</p>
            <p class="text-xs text-gray-500">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-base font-semibold text-gray-800">📋 Liste des commandes</h2>
        <a href="{{ route('admin.orders.create') }}"
            class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-4 py-2 rounded-lg text-sm transition">
            ➕ Nouvelle commande
        </a>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        @if($orders->isEmpty())
            <div class="text-center text-gray-400 py-16">
                <p class="text-4xl mb-3">📦</p>
                <p class="text-sm">Aucune commande pour le moment.</p>
                <a href="{{ route('admin.orders.create') }}" class="mt-3 inline-block text-yellow-600 hover:underline text-sm">
                    Créer la première commande →
                </a>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Référence</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Fournisseur</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Livraison prévue</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Statut</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($orders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-mono font-semibold text-blue-600">{{ $order->reference }}</td>
                        <td class="px-4 py-3 text-gray-800">{{ $order->supplier->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $order->order_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-600">
                            {{ $order->expected_date ? $order->expected_date->format('d/m/Y') : '—' }}
                        </td>
                        <td class="px-4 py-3 font-semibold text-gray-800">
                            {{ number_format($order->total_amount, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $colors = ['en_attente' => 'yellow', 'confirmee' => 'blue', 'recue' => 'green', 'annulee' => 'red'];
                                $color = $colors[$order->status] ?? 'gray';
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-{{ $color }}-100 text-{{ $color }}-700">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.orders.show', $order) }}"
                                class="text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1.5 rounded-lg transition">
                                👁️ Voir
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3 border-t border-gray-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

@endsection