@extends('layouts.app')

@section('title', 'Inventaires')
@section('page-title', 'Inventaires Physiques')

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

<div class="flex justify-between items-center mb-5">
    <div>
        <span class="text-sm text-slate-500">Total : </span>
        <span class="font-bold text-slate-800">{{ $inventories->total() }} inventaire(s)</span>
    </div>
    <a href="{{ route('admin.inventories.create') }}"
        class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-4 py-2.5 rounded-xl text-sm transition">
        + Nouvel inventaire
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    @if($inventories->isEmpty())
        <div class="text-center py-16 text-slate-400">
            <p class="text-4xl mb-3">📋</p>
            <p class="text-sm">Aucun inventaire effectué.</p>
            <a href="{{ route('admin.inventories.create') }}"
                class="mt-4 inline-block bg-yellow-500 text-white px-4 py-2 rounded-xl text-sm font-medium">
                Créer le premier inventaire
            </a>
        </div>
    @else
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Référence</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Créé par</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Produits</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600">Écart total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Statut</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($inventories as $inventory)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $inventory->reference }}</td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $inventory->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-slate-700">{{ $inventory->user->name }}</td>
                    <td class="px-4 py-3 text-center text-slate-600">{{ $inventory->details->count() }}</td>
                    <td class="px-4 py-3 text-center font-bold
                        {{ $inventory->total_gap > 0 ? 'text-green-600' : ($inventory->total_gap < 0 ? 'text-red-600' : 'text-slate-400') }}">
                        {{ $inventory->total_gap > 0 ? '+' : '' }}{{ $inventory->total_gap }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-lg text-xs font-semibold
                            {{ $inventory->status === 'valide' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                            {{ $inventory->status_label }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.inventories.show', $inventory) }}"
                                class="text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1.5 rounded-lg transition">
                                👁️ Voir
                            </a>
                            @if(!$inventory->isValide())
                                <form method="POST" action="{{ route('admin.inventories.destroy', $inventory) }}"
                                    onsubmit="return confirm('Supprimer cet inventaire ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1.5 rounded-lg transition">
                                        🗑️
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-slate-100">
            {{ $inventories->links() }}
        </div>
    @endif
</div>

@endsection