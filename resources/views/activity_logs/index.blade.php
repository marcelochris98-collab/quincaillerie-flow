@extends('layouts.app')

@section('title', 'Journal d\'activité')
@section('page-title', 'Journal d\'activité')

@section('content')

    {{-- FILTRES --}}
    <div class="bg-white rounded-2xl shadow-sm p-5 mb-5 border border-slate-100">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Utilisateur</label>
                <select name="user_id"
                    class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="">Tous</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Action</label>
                <select name="action"
                    class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="">Toutes</option>
                    <option value="connexion" {{ request('action') == 'connexion' ? 'selected' : '' }}>Connexion</option>
                    <option value="deconnexion" {{ request('action') == 'deconnexion' ? 'selected' : '' }}>Déconnexion</option>
                    <option value="vente" {{ request('action') == 'vente' ? 'selected' : '' }}>Vente</option>
                    <option value="stock" {{ request('action') == 'stock' ? 'selected' : '' }}>Stock</option>
                </select>
            </div>
            <button type="submit"
                class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-4 py-2 rounded-xl text-sm transition">
                🔍 Filtrer
            </button>
            <a href="{{ route('admin.activity_logs.index') }}"
                class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-4 py-2 rounded-xl text-sm transition">
                ↺ Réinitialiser
            </a>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-slate-100">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-800">🔍 Activités récentes</h2>
            <span class="text-xs text-slate-400">{{ $logs->total() }} entrées</span>
        </div>

        @if($logs->isEmpty())
            <div class="text-center py-16 text-slate-400">
                <p class="text-4xl mb-3">📋</p>
                <p class="text-sm">Aucune activité enregistrée.</p>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Date/Heure</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Utilisateur</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Action</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Description</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($logs as $log)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 bg-yellow-500 rounded-lg flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($log->user_name ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-slate-800">{{ $log->user_name ?? 'Inconnu' }}</p>
                                    <p class="text-xs text-slate-400">{{ ucfirst($log->user_role ?? '') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $colors = [
                                    'connexion'    => 'green',
                                    'deconnexion'  => 'slate',
                                    'vente'        => 'blue',
                                    'stock'        => 'orange',
                                    'suppression'  => 'red',
                                ];
                                $color = $colors[$log->action] ?? 'slate';
                            @endphp
                            <span class="px-2 py-1 rounded-lg text-xs font-semibold bg-{{ $color }}-100 text-{{ $color }}-700">
                                {{ ucfirst($log->action) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $log->description }}</td>
                        <td class="px-4 py-3 text-xs text-slate-400 font-mono">{{ $log->ip_address }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

@endsection