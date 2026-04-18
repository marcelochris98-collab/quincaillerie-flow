<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['product', 'user'])
                              ->orderBy('created_at', 'desc');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $movements = $query->paginate(20);
        $products  = Product::orderBy('name')->get();

        return view('stock_movements.index', compact('movements', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:entree,sortie,casse',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'nullable|string|max:255',
        ], [
            'product_id.required' => 'Sélectionnez un produit.',
            'type.required'       => 'Choisissez un type de mouvement.',
            'quantity.required'   => 'Saisissez une quantité.',
            'quantity.min'        => 'La quantité doit être au moins 1.',
        ]);

        $product = Product::findOrFail($request->product_id);

        // ── VALIDATIONS MÉTIER ──────────────────────────────

        if (in_array($request->type, ['sortie', 'casse'])) {

            // 1. Stock insuffisant
            if ($product->quantity < $request->quantity) {
                return back()->withInput()->withErrors([
                    'quantity' => "⚠️ Stock insuffisant pour « {$product->name} » — "
                        . "disponible : {$product->quantity}, demandé : {$request->quantity}."
                ]);
            }

            // 2. Stock déjà à zéro
            if ($product->quantity === 0) {
                return back()->withInput()->withErrors([
                    'quantity' => "❌ « {$product->name} » est déjà en rupture de stock."
                ]);
            }

            // 3. Motif obligatoire pour une casse
            if ($request->type === 'casse' && empty($request->reason)) {
                return back()->withInput()->withErrors([
                    'reason' => '⚠️ Le motif est obligatoire pour une casse.'
                ]);
            }

            $product->decrement('quantity', $request->quantity);

        } else {
            // 4. Entrée — quantité excessive (sécurité)
            if ($request->quantity > 10000) {
                return back()->withInput()->withErrors([
                    'quantity' => '⚠️ Quantité trop élevée (max 10 000). Veuillez vérifier.'
                ]);
            }

            $product->increment('quantity', $request->quantity);
        }

        StockMovement::create([
            'product_id' => $request->product_id,
            'user_id'    => Auth::id(),
            'type'       => $request->type,
            'quantity'   => $request->quantity,
            'reason'     => $request->reason ?? null,
        ]);

        return back()->with('success', '✅ Mouvement de stock enregistré avec succès !');
    }
}