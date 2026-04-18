<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Category;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        return view('suppliers.index', compact('suppliers', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:150',
            'specialization' => 'nullable|string|max:100',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string|max:255',
        ], [
            'name.required' => 'Le nom du fournisseur est obligatoire.',
        ]);

        Supplier::create($request->only(['name', 'specialization', 'phone', 'address']));

        return back()->with('success', 'Fournisseur ajouté avec succès.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name'           => 'required|string|max:150',
            'specialization' => 'nullable|string|max:100',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string|max:255',
        ]);

        $supplier->update($request->only(['name', 'specialization', 'phone', 'address']));

        return back()->with('success', 'Fournisseur modifié avec succès.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->products()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer : des produits sont liés à ce fournisseur.');
        }

        $supplier->delete();
        return back()->with('success', 'Fournisseur supprimé.');
    }
}