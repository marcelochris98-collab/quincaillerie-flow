@extends('layouts.app')

@section('title', 'Retours & Remboursements')
@section('page-title', 'Retours & Remboursements')

@section('content')

@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 rounded-2xl px-4 py-3 mb-5 text-sm font-medium">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-slate-100">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-sm font-bold text-slate-800">📦 Historique des retours</h2>
        <span class="text-xs text-slate-400">{{ $returns->total() }} retour(s)</span>
    </div>

    @if($returns->isEmpty())
        <div class="text-center py-16 text-slate-400">
            <p class="text-4xl mb-3">📦</p>
            <p class="text-sm">Aucun retour enregistré.</p>
        </div>
    @else
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Vente #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Type</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Articles</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Motif</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600">Remboursement</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600">Traité par</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($returns as $return)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-4 py-3 text-xs text-slate-500">
                        {{ $return->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('sales.receipt', $return->sale_id) }}"
                            class="text-yellow-600 hover:underline font-medium">
                            #{{ $return->sale_id }}
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-lg text-xs font-semibold
                            {{ $return->type === 'remboursement' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $return->type_label }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-600">
                        {{ $return->details->count() }} article(s)
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-500">
                        {{ $return->reason ?? '—' }}
                    </td>
                    <td class="px-4 py-3 text-right font-bold
                        {{ $return->type === 'remboursement' ? 'text-red-600' : 'text-slate-400' }}">
                        @if($return->type === 'remboursement')
                            -{{ number_format($return->total_refund, 0, ',', ' ') }} FCFA
                        @else
                            —
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-600">
                        {{ $return->user->name }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-slate-100">
            {{ $returns->links() }}
        </div>
    @endif
</div>

@endsection