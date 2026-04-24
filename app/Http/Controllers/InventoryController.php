<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\InventoryDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with(['user', 'details'])
                                ->orderBy('created_at', 'desc')
                                ->paginate(20);
        return view('inventories.index', compact('inventories'));
    }

    public function create()
    {
        $products = Product::with('category')
                           ->orderBy('name')
                           ->get();
        return view('inventories.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'notes'                        => 'nullable|string|max:500',
            'items'                        => 'required|array|min:1',
            'items.*.real_quantity'        => 'required|integer|min:0',
        ], [
            'items.required' => 'Aucun produit trouvé.',
            'items.*.real_quantity.min' => 'La quantité ne peut pas être négative.',
        ]);

        DB::transaction(function () use ($request) {

            // Générer une référence unique
            $reference = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $inventory = Inventory::create([
                'user_id'   => Auth::id(),
                'reference' => $reference,
                'status'    => 'brouillon',
                'notes'     => $request->notes,
            ]);

            foreach ($request->items as $productId => $item) {
                $product = Product::find($productId);
                if (!$product) continue;

                $realQty        = (int) $item['real_quantity'];
                $theoreticalQty = $product->quantity;
                $gap            = $realQty - $theoreticalQty;

                InventoryDetail::create([
                    'inventory_id'         => $inventory->id,
                    'product_id'           => $productId,
                    'theoretical_quantity' => $theoreticalQty,
                    'real_quantity'        => $realQty,
                    'gap'                  => $gap,
                ]);
            }

            session(['last_inventory_id' => $inventory->id]);
        });

        return redirect()->route('admin.inventories.show', session('last_inventory_id'))
                         ->with('success', '✅ Inventaire enregistré en brouillon !');
    }

    public function show(Inventory $inventory)
    {
        $inventory->load(['user', 'details.product.category']);
        return view('inventories.show', compact('inventory'));
    }

    public function validate(Inventory $inventory)
    {
        if ($inventory->isValide()) {
            return back()->withErrors(['error' => 'Cet inventaire est déjà validé.']);
        }

        DB::transaction(function () use ($inventory) {
            foreach ($inventory->details as $detail) {
                // Ajuster le stock réel selon l'écart
                $product = Product::lockForUpdate()->find($detail->product_id);
                $product->update(['quantity' => $detail->real_quantity]);
            }

            $inventory->update([
                'status'       => 'valide',
                'validated_at' => now(),
            ]);
        });

        return redirect()->route('admin.inventories.show', $inventory)
                         ->with('success', '✅ Inventaire validé — stock mis à jour !');
    }

    public function destroy(Inventory $inventory)
    {
        if ($inventory->isValide()) {
            return back()->withErrors(['error' => 'Impossible de supprimer un inventaire validé.']);
        }

        $inventory->delete();
        return redirect()->route('admin.inventories.index')
                         ->with('success', '✅ Inventaire supprimé.');
    }
}