<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['supplier', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products  = Product::orderBy('name')->get();
        return view('orders.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'  => 'required|exists:suppliers,id',
            'order_date'   => 'required|date',
            'expected_date'=> 'nullable|date|after_or_equal:order_date',
            'notes'        => 'nullable|string',
            'products'     => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity'   => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
        ], [
            'supplier_id.required' => 'Veuillez choisir un fournisseur.',
            'products.required'    => 'Ajoutez au moins un produit.',
            'products.min'         => 'Ajoutez au moins un produit.',
        ]);

        DB::transaction(function () use ($request) {
            $total = 0;
            foreach ($request->products as $p) {
                $total += $p['quantity'] * $p['unit_price'];
            }

            $order = Order::create([
                'supplier_id'   => $request->supplier_id,
                'user_id'       => Auth::id(),
                'reference'     => Order::generateReference(),
                'status'        => 'en_attente',
                'order_date'    => $request->order_date,
                'expected_date' => $request->expected_date,
                'total_amount'  => $total,
                'notes'         => $request->notes,
            ]);

            foreach ($request->products as $p) {
                OrderDetail::create([
                    'order_id'         => $order->id,
                    'product_id'       => $p['product_id'],
                    'quantity_ordered'  => $p['quantity'],
                    'quantity_received' => 0,
                    'unit_price'       => $p['unit_price'],
                    'subtotal'         => $p['quantity'] * $p['unit_price'],
                ]);
            }
        });

        return redirect()->route('admin.orders.index')
            ->with('success', 'Commande créée avec succès !');
    }

    public function show(Order $order)
    {
        $order->load(['supplier', 'user', 'details.product']);
        return view('orders.show', compact('order'));
    }

    public function receive(Order $order)
    {
        if ($order->status !== 'confirmee') {
            return back()->withErrors(['error' => 'Seules les commandes confirmées peuvent être reçues.']);
        }

        DB::transaction(function () use ($order) {
            foreach ($order->details as $detail) {
                $detail->product->increment('quantity', $detail->quantity_ordered);
                $detail->update(['quantity_received' => $detail->quantity_ordered]);
            }
            $order->update([
                'status'        => 'recue',
                'received_date' => now(),
            ]);
        });

        return back()->with('success', 'Commande reçue ! Stock mis à jour automatiquement. ✅');
    }

    public function confirm(Order $order)
    {
        if ($order->status !== 'en_attente') {
            return back()->withErrors(['error' => 'Seules les commandes en attente peuvent être confirmées.']);
        }
        $order->update(['status' => 'confirmee']);
        return back()->with('success', 'Commande confirmée !');
    }

    public function cancel(Order $order)
    {
        if (in_array($order->status, ['recue'])) {
            return back()->withErrors(['error' => 'Impossible d\'annuler une commande déjà reçue.']);
        }
        $order->update(['status' => 'annulee']);
        return back()->with('success', 'Commande annulée.');
    }
}