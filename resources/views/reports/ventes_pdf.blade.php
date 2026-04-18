<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1F2937; }
        .header { background-color: #1A3A5C; color: white; padding: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 20px; font-weight: bold; }
        .header p { font-size: 11px; opacity: 0.8; margin-top: 4px; }
        .badge { display: inline-block; background-color: #E8A020; color: white; padding: 3px 10px; border-radius: 4px; font-size: 10px; font-weight: bold; }
        .section-title { font-size: 13px; font-weight: bold; color: #1A3A5C; border-bottom: 2px solid #E8A020; padding-bottom: 5px; margin: 16px 0 10px; }
        .stats-grid { display: table; width: 100%; margin-bottom: 16px; }
        .stat-box { display: table-cell; width: 25%; padding: 10px; background: #F3F4F6; border-radius: 6px; text-align: center; }
        .stat-box + .stat-box { border-left: 4px solid white; }
        .stat-value { font-size: 16px; font-weight: bold; color: #1A3A5C; }
        .stat-label { font-size: 9px; color: #6B7280; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        thead tr { background-color: #1A3A5C; color: white; }
        thead th { padding: 8px 6px; text-align: left; font-size: 10px; }
        tbody tr:nth-child(even) { background-color: #F9FAFB; }
        tbody td { padding: 7px 6px; border-bottom: 1px solid #E5E7EB; font-size: 10px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        tfoot td { padding: 8px 6px; font-weight: bold; background-color: #FFF8EC; border-top: 2px solid #E8A020; }
        .modes-table { display: table; width: 100%; }
        .mode-row { display: table-row; }
        .mode-cell { display: table-cell; padding: 6px 10px; background: #F9FAFB; border-bottom: 1px solid #E5E7EB; font-size: 10px; }
        .footer { margin-top: 30px; text-align: center; color: #9CA3AF; font-size: 9px; border-top: 1px solid #E5E7EB; padding-top: 10px; }
    </style>
</head>
<body>

    {{-- En-tête --}}
    <div class="header">
       <h1>{{ $settings->shop_name ??' MetalCore'  }}</h1>
        <p>{{ $settings->address }} @if($settings->phone) | Tél: {{ $settings->phone }} @endif</p>
        <p style="margin-top: 8px;">
            <span class="badge">RAPPORT DES VENTES</span>
        </p>
        <p style="margin-top: 6px; font-size: 10px;">
            Période : du {{ $dateDebut->format('d/m/Y') }} au {{ $dateFin->format('d/m/Y') }}
            &nbsp;|&nbsp; Généré le {{ now()->format('d/m/Y à H:i') }}
        </p>
    </div>

    {{-- Statistiques --}}
    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-value">{{ $sales->count() }}</div>
            <div class="stat-label">Ventes totales</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ number_format($totalGeneral, 0, ',', ' ') }}</div>
            <div class="stat-label">Total {{ $settings->currency }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $sales->count() > 0 ? number_format($totalGeneral / $sales->count(), 0, ',', ' ') : 0 }}</div>
            <div class="stat-label">Panier moyen {{ $settings->currency }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $sales->where('client_id', '!=', null)->count() }}</div>
            <div class="stat-label">Clients fidèles</div>
        </div>
    </div>

    {{-- Répartition par mode --}}
    <div class="section-title">Répartition par mode de paiement</div>
    <table>
        <thead>
            <tr>
                <th>Mode de paiement</th>
                <th class="text-center">Nb. ventes</th>
                <th class="text-right">Montant</th>
                <th class="text-right">% du total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $modes = [
                    'cash'         => '💵 Espèces',
                    'cheque'       => '🧾 Chèque',
                    'orange_money' => '🟠 Orange Money',
                    'mtn_money'    => '🟡 MTN Money',
                ];
            @endphp
            @foreach($modes as $key => $label)
            @php
                $montant = $totalParMode[$key];
                $nb = $sales->where('payment_mode', $key)->count();
                $pct = $totalGeneral > 0 ? round($montant / $totalGeneral * 100, 1) : 0;
            @endphp
            @if($montant > 0)
            <tr>
                <td>{{ $label }}</td>
                <td class="text-center">{{ $nb }}</td>
                <td class="text-right">{{ number_format($montant, 0, ',', ' ') }} {{ $settings->currency }}</td>
                <td class="text-right">{{ $pct }}%</td>
            </tr>
            @endif
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td>TOTAL</td>
                <td class="text-center">{{ $sales->count() }}</td>
                <td class="text-right">{{ number_format($totalGeneral, 0, ',', ' ') }} {{ $settings->currency }}</td>
                <td class="text-right">100%</td>
            </tr>
        </tfoot>
    </table>

    {{-- Détail des ventes --}}
    <div class="section-title">Détail des ventes</div>
    @if($sales->isEmpty())
        <p style="text-align:center; color:#9CA3AF; padding: 20px;">Aucune vente pour cette période.</p>
    @else
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Caissier</th>
                <th>Client</th>
                <th class="text-center">Articles</th>
                <th>Paiement</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td>#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $sale->user->name }}</td>
                <td>{{ $sale->client ? $sale->client->name : 'Passager' }}</td>
                <td class="text-center">{{ $sale->details->count() }}</td>
                <td>{{ $modes[$sale->payment_mode] ?? $sale->payment_mode }}</td>
                <td class="text-right">{{ number_format($sale->total_amount, 0, ',', ' ') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6">TOTAL GÉNÉRAL</td>
                <td class="text-right">{{ number_format($totalGeneral, 0, ',', ' ') }} {{ $settings->currency }}</td>
            </tr>
        </tfoot>
    </table>
    @endif

    <div class="footer">
        {{ $settings->shop_name }} — Rapport généré automatiquement par Quincaillerie-Flow — {{ now()->format('d/m/Y à H:i') }}
    </div>

</body>
</html>