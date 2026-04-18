<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Client;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ── CA et ventes du jour ──
        $ventesJour = Sale::whereDate('created_at', Carbon::today())->get();
        $caJour     = $ventesJour->sum('total_amount');
        $nbVentes   = $ventesJour->count();

        // ── Stock ──
        $totalProduits  = Product::count();
        $alertesStock   = Product::whereColumn('quantity', '<=', 'alert_threshold')->get();
        $nbAlertes      = $alertesStock->count();

        // ── Clients ──
        $totalClients  = Client::count();
        $clientsFideles = Client::where('type', 'fidele')->count();

        // ── Évolution ventes 7 derniers jours ──
        $ventes7Jours = collect(range(6, 0))->map(function ($i) {
            $date = Carbon::today()->subDays($i);
            return [
                'date'  => $date->format('d/m'),
                'total' => Sale::whereDate('created_at', $date)->sum('total_amount'),
                'count' => Sale::whereDate('created_at', $date)->count(),
            ];
        });

        // ── Top 5 produits les plus vendus ──
        $topProduits = DB::table('sale_details')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(sale_details.quantity) as total_vendu'),
                     DB::raw('SUM(sale_details.subtotal) as total_ca'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_vendu')
            ->limit(5)
            ->get();

        // ── Dernières ventes ──
        $dernieresVentes = Sale::with(['user', 'client'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // ── CA du mois en cours ──
        $caMois = Sale::whereYear('created_at', Carbon::now()->year)
                      ->whereMonth('created_at', Carbon::now()->month)
                      ->sum('total_amount');

        return view('dashboard', compact(
            'user', 'caJour', 'nbVentes', 'totalProduits',
            'nbAlertes', 'alertesStock', 'totalClients', 'clientsFideles',
            'ventes7Jours', 'topProduits', 'dernieresVentes', 'caMois'
        ));
    }
}