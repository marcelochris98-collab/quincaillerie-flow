<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\SaleReturnDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleReturnController extends Controller
{
    public function index()
    {
        $returns = SaleReturn::with(['sale', 'user', 'details.product'])
                             ->orderBy('created_at', 'desc')
                             ->paginate(20);
        return view('sale_returns.index', compact('returns'));
    }

    public function create(Sale $sale)
    {
        $sale->load(['details.product', 'client']);
        return view('sale_returns.create', compact('sale'));
    }

    public function store(Request $request, Sale $sale)
    {
        $request->validate([
            'type'    => 'required|in:remboursement,echange',
            'reason'  => 'nullable|string|max:255',
            'items'   => 'required|array|min:1',
            'items.*.quantity_returned' => 'required|integer|min:0',
        ]);

        // ── VALIDATION MÉTIER ──────────────────────────────

        $details = [];
        $total_refund = 0;
        $errors = [];
        $hasItems = false;

        foreach ($request->items as $detail_id => $item) {
            $qty = (int) $item['quantity_returned'];
            if ($qty <= 0) continue;

            $hasItems = true;
            $saleDetail = $sale->details->find($detail_id);

            if (!$saleDetail) continue;

            // 1. Quantité retournée ne dépasse pas la quantité vendue
            if ($qty > $saleDetail->quantity) {
                $errors[] = "⚠️ Impossible de retourner {$qty} unité(s) de « {$saleDetail->product->name} » — seulement {$saleDetail->quantity} vendue(s).";
                continue;
            }

            // 2. Vérifier si déjà retourné
            $dejaRetourne = SaleReturnDetail::whereHas('saleReturn', function($q) use ($sale) {
                    $q->where('sale_id', $sale->id);
                })
                ->where('product_id', $saleDetail->product_id)
                ->sum('quantity_returned');

            if ($dejaRetourne + $qty > $saleDetail->quantity) {
                $restant = $saleDetail->quantity - $dejaRetourne;
                $errors[] = "⚠️ « {$saleDetail->product->name} » — maximum retournable : {$restant} unité(s).";
                continue;
            }

            $subtotal = $saleDetail->unit_price * $qty;
            $total_refund += $subtotal;

            $details[] = [
                'product_id'        => $saleDetail->product_id,
                'product'           => $saleDetail->product,
                'quantity_returned' => $qty,
                'unit_price'        => $saleDetail->unit_price,
                'subtotal'          => $subtotal,
            ];
        }

        // 3. Aucun article sélectionné
        if (!$hasItems || empty($details)) {
            return back()->withInput()->withErrors([
                'items' => '⚠️ Sélectionnez au moins un article à retourner.'
            ]);
        }

        if (!empty($errors)) {
            return back()->withInput()->withErrors(['metier' => $errors]);
        }

        // ── ENREGISTREMENT ────────────────────────────────

        DB::transaction(function () use ($request, $sale, $details, $total_refund) {
            $saleReturn = SaleReturn::create([
                'sale_id'      => $sale->id,
                'user_id'      => Auth::id(),
                'type'         => $request->type,
                'total_refund' => $request->type === 'remboursement' ? $total_refund : 0,
                'reason'       => $request->reason,
            ]);

            foreach ($details as $detail) {
                SaleReturnDetail::create([
                    'sale_return_id'    => $saleReturn->id,
                    'product_id'        => $detail['product_id'],
                    'quantity_returned' => $detail['quantity_returned'],
                    'unit_price'        => $detail['unit_price'],
                    'subtotal'          => $detail['subtotal'],
                ]);

                // Remettre en stock si remboursement ou échange
                $detail['product']->increment('quantity', $detail['quantity_returned']);
            }
        });

        return redirect()->route('sales.index')
                         ->with('success', '✅ Retour enregistré et stock mis à jour !');
    }
}