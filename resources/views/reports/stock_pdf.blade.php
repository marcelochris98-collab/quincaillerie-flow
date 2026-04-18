<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1F2937; }
        .header { background-color: #1A3A5C; color: white; padding: 16px 20px; margin-bottom: 16px; }
        .header h1 { font-size: 18px; font-weight: bold; }
        .header p { font-size: 10px; opacity: 0.8; margin-top: 3px; }
        .badge { display: inline-block; background-color: #E8A020; color: white; padding: 3px 10px; border-radius: 4px; font-size: 9px; font-weight: bold; }
        .section-title { font-size: 12px; font-weight: bold; color: #1A3A5C; border-bottom: 2px solid #E8A020; padding-bottom: 4px; margin: 14px 0 8px; }
        .stats-grid { display: table; width: 100%; margin-bottom: 14px; }
        .stat-box { display: table-cell; width: 25%; padding: 8px; background: #F3F4F6; text-align: center; }
        .stat-box + .stat-box { border-left: 3px solid white; }
        .stat-value { font-size: 15px; font-weight: bold; color: #1A3A5C; }
        .stat-label { font-size: 8px; color: #6B7280; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background-color: #1A3A5C; color: white; }
        thead th { padding: 7px 5px; text-align: left; font-size: 9px; }
        tbody tr:nth-child(even) { background-color: #F9FAFB; }
        tbody td { padding: 6px 5px; border-bottom: 1px solid #E5E7EB; font-size: 9px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .alerte { background-color: #FEF2F2 !important; color: #DC2626; font-weight: bold; }
        .ok { color: #16A34A; font-weight: bold; }
        tfoot td { padding: 7px 5px; font-weight: bold; background-color: #FFF8EC; border-top: 2px solid #E8A020; font-size: 9px; }
        .footer { margin-top: 20px; text-align: center; color: #9CA3AF; font-size: 8px; border-top: 1px solid #E5E7EB; padding-top: 8px; }
    </style>
</head>
<body>

    {{-- En-tête --}}
    <div class="header">
        <h1>{{ $settings->shop_name ??' MetalCore'  }}</h1>
        <p>{{ $settings->address }} @if($settings->phone) | Tél: {{ $settings->phone }} @endif</p>
        <p style="margin-top: 6px;">
            <span class="badge">RAPPORT DE STOCK</span>
        </p>
        <p style="margin-top: 5px; font-size: 9px;">
            Généré le {{ now()->format('d/m/Y à H:i') }}
        </p>
    </div>

    {{-- Statistiques --}}
    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-value">{{ $products->count() }}</div>
            <div class="stat-label">Produits référencés</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $products->sum('quantity') }}</div>
            <div class="stat-label">Unités en stock</div>
        </div>
        <div class="stat-box">
            <div class="stat-value" style="color: #DC2626;">{{ $alertes->count() }}</div>
            <div class="stat-label">Alertes stock bas</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ number_format($valeurTotale, 0, ',', ' ') }}</div>
            <div class="stat-label">Valeur stock {{ $settings->currency }}</div>
        </div>
    </div>

    {{-- Alertes stock bas --}}
    @if($alertes->count() > 0)
    <div class="section-title">⚠️ Produits en alerte stock bas</div>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Référence</th>
                <th>Catégorie</th>
                <th class="text-center">Stock actuel</th>
                <th class="text-center">Seuil alerte</th>
                <th>Fournisseur</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alertes as $produit)
            <tr class="alerte">
                <td>{{ $produit->name }}</td>
                <td>{{ $produit->reference }}</td>
                <td>{{ $produit->category->name }}</td>
                <td class="text-center">{{ $produit->quantity }}</td>
                <td class="text-center">{{ $produit->alert_threshold }}</td>
                <td>{{ $produit->supplier->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- Tous les produits --}}
    <div class="section-title">📦 État complet du stock</div>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Référence</th>
                <th>Catégorie</th>
                <th>Fournisseur</th>
                <th class="text-right">Prix achat</th>
                <th class="text-right">Prix vente</th>
                <th class="text-center">Quantité</th>
                <th class="text-right">Valeur stock</th>
                <th class="text-center">Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $produit)
            <tr class="{{ $produit->isLowStock() ? 'alerte' : '' }}">
                <td>{{ $produit->name }}</td>
                <td>{{ $produit->reference }}</td>
                <td>{{ $produit->category->name }}</td>
                <td>{{ $produit->supplier->name ?? '-'}}</td>
                <td class="text-right">{{ number_format($produit->price_buy, 0, ',', ' ') }}</td>
                <td class="text-right">{{ number_format($produit->price_sell, 0, ',', ' ') }}</td>
                <td class="text-center">{{ $produit->quantity }}</td>
                <td class="text-right">{{ number_format($produit->price_buy * $produit->quantity, 0, ',', ' ') }}</td>
                <td class="text-center {{ $produit->isLowStock() ? '' : 'ok' }}">
                    {{ $produit->isLowStock() ? '⚠️ Bas' : '✓ OK' }}
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7">VALEUR TOTALE DU STOCK</td>
                <td class="text-right">{{ number_format($valeurTotale, 0, ',', ' ') }} {{ $settings->currency }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

   <div class="footer">
    {{ $settings->shop_name ?? 'MetalCore' }} — Rapport généré automatiquement par MetalCore — {{ now()->format('d/m/Y à H:i') }}
</div>

</body>
</html>