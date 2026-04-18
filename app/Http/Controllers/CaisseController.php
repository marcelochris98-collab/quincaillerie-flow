<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CaisseController extends Controller
{
    public function index(Request $request)
    {
        // Date sélectionnée (aujourd'hui par défaut)
        $date = $request->filled('date')
            ? Carbon::parse($request->date)
            : Carbon::today();

        // Ventes du jour
        $sales = Sale::with(['user', 'client', 'details'])
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        // Total général du jour
        $totalJour = $sales->sum('total_amount');

        // Totaux par mode de paiement
        $totalParMode = [
            'cash'         => $sales->where('payment_mode', 'cash')->sum('total_amount'),
            'cheque'       => $sales->where('payment_mode', 'cheque')->sum('total_amount'),
            'orange_money' => $sales->where('payment_mode', 'orange_money')->sum('total_amount'),
            'mtn_money'    => $sales->where('payment_mode', 'mtn_money')->sum('total_amount'),
        ];

        // Totaux par caissier
        $totalParCaissier = $sales->groupBy('user_id')->map(function ($ventesUser) {
            $user = $ventesUser->first()->user;
            return [
                'name'   => $user->name,
                'count'  => $ventesUser->count(),
                'total'  => $ventesUser->sum('total_amount'),
            ];
        })->values();

        // Nombre de ventes
        $nombreVentes = $sales->count();

        // Panier moyen
        $panierMoyen = $nombreVentes > 0 ? $totalJour / $nombreVentes : 0;

        // Liste des caissiers pour filtre (Admin)
        $caissiers = User::all();

        return view('caisse.index', compact(
            'sales', 'date', 'totalJour', 'totalParMode',
            'totalParCaissier', 'nombreVentes', 'panierMoyen', 'caissiers'
        ));
    }
}