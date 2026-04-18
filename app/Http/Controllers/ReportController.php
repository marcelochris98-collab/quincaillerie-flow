<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    // Export PDF Ventes
    public function exportVentes(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after_or_equal:date_debut',
        ], [
            'date_debut.required' => 'La date de début est obligatoire.',
            'date_fin.required'   => 'La date de fin est obligatoire.',
            'date_fin.after_or_equal' => 'La date de fin doit être après la date de début.',
        ]);

        $dateDebut = Carbon::parse($request->date_debut)->startOfDay();
        $dateFin   = Carbon::parse($request->date_fin)->endOfDay();

        $sales = Sale::with(['user', 'client', 'details.product'])
            ->whereBetween('created_at', [$dateDebut, $dateFin])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalGeneral = $sales->sum('total_amount');
        $settings     = Setting::getSettings();

        $totalParMode = [
            'cash'         => $sales->where('payment_mode', 'cash')->sum('total_amount'),
            'cheque'       => $sales->where('payment_mode', 'cheque')->sum('total_amount'),
            'orange_money' => $sales->where('payment_mode', 'orange_money')->sum('total_amount'),
            'mtn_money'    => $sales->where('payment_mode', 'mtn_money')->sum('total_amount'),
        ];

        $pdf = Pdf::loadView('reports.ventes_pdf', compact(
            'sales', 'totalGeneral', 'totalParMode',
            'dateDebut', 'dateFin', 'settings'
        ))->setPaper('a4', 'portrait');

        $filename = 'rapport_ventes_' . $dateDebut->format('d-m-Y') . '_au_' . $dateFin->format('d-m-Y') . '.pdf';

        return $pdf->download($filename);
    }

    // Export PDF Stock
    public function exportStock()
    {
        $products = Product::with(['category', 'supplier'])
            ->orderBy('name')
            ->get();

        $settings      = Setting::getSettings();
        $alertes        = $products->filter(fn($p) => $p->isLowStock());
        $valeurTotale  = $products->sum(fn($p) => $p->price_buy * $p->quantity);

        $pdf = Pdf::loadView('reports.stock_pdf', compact(
            'products', 'settings', 'alertes', 'valeurTotale'
        ))->setPaper('a4', 'landscape');

        $filename = 'rapport_stock_' . now()->format('d-m-Y') . '.pdf';

        return $pdf->download($filename);
    }
}