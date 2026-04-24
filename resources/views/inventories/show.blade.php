@extends('layouts.app')

@section('title', 'Inventaire ' . $inventory->reference)
@section('page-title', 'Détail Inventaire')

@section('content')

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-2xl border border-green-200 text-sm font-medium">
        {{ session('success') }}
    </div>
@endif

@if($errors->has('error'))
    <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 rounded-2xl border border-red-200 text-sm">
        ❌ {{ $errors->first('error') }}
    </div>
@endif

{{-- EN-TÊTE --}}
<div class="bg-white rounded-2xl shadow-sm p-5 mb-5 border border-slate-100">
    <div class="flex items-start justify-between">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <h2 class="text-lg font-bold text-slate-800">{{ $inventory->reference }}</h2>
                <span class="px-2 py-1 rounded-lg text-xs font-semibold
                    {{ $inventory->status === 'valide' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                    {{ $inventory->status_label }}
                </span>
            </div>
            <div class="grid grid-cols-3 gap-6 text-sm mt-3">
                <div>
                    <p class="text-xs text-slate-400">Créé par</p>
                    <p class="font-medium text-slate-700">{{ $inventory->user->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Date création</p>
                    <p class="font-medium text-slate-700">{{ $inventory->created_at->format('d/m/Y H:i') }}</p>
                </div>
                @if($inventory->isValide())
                <div>
                    <p class="text-xs text-slate-400">Validé le</p>
                    <p class="font-medium text-green-600">{{ $inventory->validated_at->format('d/m/Y H:i') }}</p>
                </div>
                @endif
            </div>
            @if($inventory->notes)
                <p class="mt-3 text-sm text-slate-500 italic">📝 {{ $inventory->notes }}</p>
            @endif
        </div>

        {{-- Actions --}}
        <div class="flex gap-3">
            @if(!$inventory->isValide())
                <form method="POST" action="{{ route('admin.inventories.validate', $inventory) }}"
                    onsubmit="return confirm('Valider cet inventaire ? Le stock sera ajusté selon les quantités réelles.')">
                    @csrf
                    <button type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white font-bold px-4 py-2.5 rounded-xl text-sm transition">
                        ✅ Valider & Ajuster stock
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.inventories.index') }}"
                class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-4 py-2.5 rounded-xl text-sm transition">
                ← Retour
            </a>
        </div>
    </div>
</div>

{{-- STATS --}}
@php
    $excedents = $inventory->details->where('gap', '>', 0)->count();
    $manquants  = $inventory->details->where('gap', '<', 0)->count();
    $ok         = $inventory->details->where('gap', 0)->count();
@endphp
<div class="grid grid-cols-4 gap-4 mb-5">
    <div class="bg-white rounded-2xl p-4 border border-slate-100 text-center">
        <p class="text-2xl font-bold text-slate-800">{{ $inventory->details->count() }}</p>
        <p class="text-xs text-slate-500 mt-1">Produits contrôlés</p>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-100 text-center">
        <p class="text-2xl font-bold text-green-600">{{ $excedents }}</p>
        <p class="text-xs text-slate-500 mt-1">Excédents</p>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-100 text-center">
        <p class="text-2xl font-bold text-red-600">{{ $manquants }}</p>
        <p class="text-xs text-slate-500 mt-1">Manquants</p>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-100 text-center">
        <p class="text-2xl font-bold text-slate-400">{{ $ok }}</p>
        <p class="text-xs text-slate-500 mt-1">Sans écart</p>
    </div>
</div>

{{-- TABLEAU DÉTAIL --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100">
        <h2 class="text-sm font-bold text-slate-800">📦 Détail du comptage</h2>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Produit</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Catégorie</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Qté théorique</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Qté réelle</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Écart</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Statut</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($inventory->details as $detail)
            <tr class="hover:bg-slate-50 {{ $detail->gap < 0 ? 'bg-red-50' : ($detail->gap > 0 ? 'bg-green-50' : '') }}">
                <td class="px-4 py-3">
                    <p class="font-medium text-slate-800">{{ $detail->product->name }}</p>
                    <p class="text-xs text-slate-400">{{ $detail->product->reference }}</p>
                </td>
                <td class="px-4 py-3 text-xs text-slate-500">{{ $detail->product->category->name }}</td>
                <td class="px-4 py-3 text-center text-slate-600">{{ $detail->theoretical_quantity }}</td>
                <td class="px-4 py-3 text-center font-bold text-slate-800">{{ $detail->real_quantity }}</td>
                <td class="px-4 py-3 text-center font-bold
                    {{ $detail->gap > 0 ? 'text-green-600' : ($detail->gap < 0 ? 'text-red-600' : 'text-slate-400') }}">
                    {{ $detail->gap > 0 ? '+' : '' }}{{ $detail->gap }}
                </td>
                <td class="px-4 py-3 text-center">
                    @if($detail->gap === 0)
                        <span class="px-2 py-1 bg-slate-100 text-slate-500 rounded-lg text-xs">✓ OK</span>
                    @elseif($detail->gap > 0)
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs">↑ Excédent</span>
                    @else
                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-lg text-xs">↓ Manquant</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection