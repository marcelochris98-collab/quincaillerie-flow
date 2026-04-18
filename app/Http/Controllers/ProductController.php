<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('reference', 'like', '%' . $request->search . '%');
            });
        }

        $products   = $query->orderBy('name')->paginate(20);
        $categories = Category::orderBy('name')->get();
        $suppliers  = Supplier::orderBy('name')->get();

        return view('products.index', compact('products', 'categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:200',
            'reference'       => 'required|string|max:100|unique:products,reference',
            'category_id'     => 'required|exists:categories,id',
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'price_buy'       => 'required|numeric|min:0',
            'price_sell'      => 'required|numeric|min:0',
            'quantity'        => 'required|integer|min:0',
            'alert_threshold' => 'required|integer|min:0',
        ], [
            'name.required'        => 'Le nom est obligatoire.',
            'reference.required'   => 'La référence est obligatoire.',
            'reference.unique'     => 'Cette référence existe déjà.',
            'category_id.required' => 'La catégorie est obligatoire.',
            'price_buy.required'   => 'Le prix d\'achat est obligatoire.',
            'price_sell.required'  => 'Le prix de vente est obligatoire.',
            'quantity.required'    => 'La quantité est obligatoire.',
        ]);

        // ── VALIDATIONS MÉTIER ──────────────────────────────

        // 1. Prix de vente doit être >= prix d'achat
        if ($request->price_sell < $request->price_buy) {
            return back()->withInput()->withErrors([
                'price_sell' => '⚠️ Le prix de vente (' . number_format($request->price_sell, 0, ',', ' ') . ' FCFA) ne peut pas être inférieur au prix d\'achat (' . number_format($request->price_buy, 0, ',', ' ') . ' FCFA).'
            ]);
        }

        // 2. Seuil d'alerte ne doit pas dépasser le stock initial
        if ($request->alert_threshold > $request->quantity && $request->quantity > 0) {
            return back()->withInput()->withErrors([
                'alert_threshold' => '⚠️ Le seuil d\'alerte ne devrait pas dépasser la quantité en stock.'
            ]);
        }

        // 3. Prix de vente à 0 — avertissement
        if ($request->price_sell == 0) {
            return back()->withInput()->withErrors([
                'price_sell' => '⚠️ Le prix de vente est à 0 FCFA. Veuillez vérifier.'
            ]);
        }

        Product::create($request->only([
            'name', 'reference', 'category_id', 'supplier_id',
            'price_buy', 'price_sell', 'quantity', 'alert_threshold'
        ]));

        return back()->with('success', '✅ Produit ajouté avec succès.');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'            => 'required|string|max:200',
            'reference'       => 'required|string|max:100|unique:products,reference,' . $product->id,
            'category_id'     => 'required|exists:categories,id',
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'price_buy'       => 'required|numeric|min:0',
            'price_sell'      => 'required|numeric|min:0',
            'quantity'        => 'required|integer|min:0',
            'alert_threshold' => 'required|integer|min:0',
        ]);

        // ── VALIDATIONS MÉTIER ──────────────────────────────

        // 1. Prix de vente >= prix d'achat
        if ($request->price_sell < $request->price_buy) {
            return back()->withInput()->withErrors([
                'price_sell' => '⚠️ Le prix de vente (' . number_format($request->price_sell, 0, ',', ' ') . ' FCFA) ne peut pas être inférieur au prix d\'achat (' . number_format($request->price_buy, 0, ',', ' ') . ' FCFA).'
            ]);
        }

        // 2. Prix de vente à 0
        if ($request->price_sell == 0) {
            return back()->withInput()->withErrors([
                'price_sell' => '⚠️ Le prix de vente est à 0 FCFA. Veuillez vérifier.'
            ]);
        }

        $product->update($request->only([
            'name', 'reference', 'category_id', 'supplier_id',
            'price_buy', 'price_sell', 'quantity', 'alert_threshold'
        ]));

        return back()->with('success', '✅ Produit modifié avec succès.');
    }

    public function destroy(Product $product)
    {
        // Vérifier si le produit a des ventes
        if ($product->saleDetails()->count() > 0) {
            return back()->withErrors([
                'error' => '❌ Impossible de supprimer « ' . $product->name . ' » — il est lié à des ventes existantes.'
            ]);
        }

        $product->delete();
        return back()->with('success', '✅ Produit supprimé.');
    }
}