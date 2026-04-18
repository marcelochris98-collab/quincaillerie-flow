<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['user', 'client', 'details'])
                     ->orderBy('created_at', 'desc')
                     ->paginate(20);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::with('category')
                           ->where('quantity', '>', 0)
                           ->orderBy('name')
                           ->get();
        $clients = Client::orderBy('name')->get();
        return view('sales.create', compact('products', 'clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'payment_mode'       => 'required|in:cash,cheque,orange_money,mtn_money',
            'amount_paid'        => 'required|numeric|min:0',
            'client_id'          => 'nullable|exists:clients,id',
        ], [
            'items.required'        => 'Ajoutez au moins un produit.',
            'payment_mode.required' => 'Choisissez un mode de paiement.',
            'amount_paid.required'  => 'Saisissez le montant reçu.',
            'amount_paid.min'       => 'Le montant reçu ne peut pas être négatif.',
        ]);

        // ── VALIDATION MÉTIER ──────────────────────────────────────

        $details = [];
        $total   = 0;
        $errors  = [];

        foreach ($request->items as $index => $item) {
            $product = Product::find($item['product_id']);

            if (!$product) {
                $errors[] = "Produit introuvable (ligne " . ($index + 1) . ").";
                continue;
            }

            // 1. Stock insuffisant
            if ($product->quantity < $item['quantity']) {
                $errors[] = "⚠️ Stock insuffisant pour « {$product->name} » — "
                    . "disponible : {$product->quantity}, demandé : {$item['quantity']}.";
            }

            // 2. Quantité zéro ou négative
            if ($item['quantity'] <= 0) {
                $errors[] = "❌ La quantité de « {$product->name} » doit être supérieure à 0.";
            }

            $subtotal = $product->price_sell * $item['quantity'];
            $total   += $subtotal;

            $details[] = [
                'product'    => $product,
                'quantity'   => $item['quantity'],
                'unit_price' => $product->price_sell,
                'subtotal'   => $subtotal,
            ];
        }

        // 3. Montant reçu insuffisant (seulement pour cash)
        if ($request->payment_mode === 'cash' && $request->amount_paid < $total) {
            $manque = number_format($total - $request->amount_paid, 0, ',', ' ');
            $errors[] = "💸 Montant reçu insuffisant — il manque {$manque} FCFA.";
        }

        // 4. Panier vide après vérification
        if (empty($details)) {
            $errors[] = "❌ Le panier est vide.";
        }

        // Si erreurs métier → retour avec messages
        if (!empty($errors)) {
            return back()
                ->withInput()
                ->withErrors(['metier' => $errors]);
        }

        // ── ENREGISTREMENT ────────────────────────────────────────

        DB::transaction(function () use ($request, $details, $total) {

            // Double vérification stock en transaction (sécurité concurrence)
            foreach ($details as $detail) {
                $fresh = Product::lockForUpdate()->find($detail['product']->id);
                if ($fresh->quantity < $detail['quantity']) {
                    throw new \Exception(
                        "Stock insuffisant pour « {$fresh->name} » au moment de l'enregistrement."
                    );
                }
            }

            $changeDue = max(0, $request->amount_paid - $total);

            $sale = Sale::create([
                'user_id'      => Auth::id(),
                'client_id'    => $request->client_id ?? null,
                'total_amount' => $total,
                'amount_paid'  => $request->amount_paid,
                'change_due'   => $changeDue,
                'payment_mode' => $request->payment_mode,
            ]);

            foreach ($details as $detail) {
                SaleDetail::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $detail['product']->id,
                    'quantity'   => $detail['quantity'],
                    'unit_price' => $detail['unit_price'],
                    'subtotal'   => $detail['subtotal'],
                ]);
                $detail['product']->decrement('quantity', $detail['quantity']);
            }

            session(['last_sale_id' => $sale->id]);
        });

        return redirect()->route('sales.receipt', session('last_sale_id'))
                         ->with('success', 'Vente enregistrée avec succès !');
    }

    public function receipt(Sale $sale)
    {
        $sale->load(['user', 'client', 'details.product']);
        return view('sales.receipt', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        foreach ($sale->details as $detail) {
            $detail->product->increment('quantity', $detail->quantity);
        }
        $sale->delete();
        return back()->with('success', 'Vente annulée et stock restauré. ✅');
    }
}