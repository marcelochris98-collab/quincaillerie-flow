<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    //afficher la liste des catégories
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.unique'   => 'Cette catégorie existe déjà.',
        ]);

        Category::create(['name' => $request->name]);

        return back()->with('success', 'Catégorie ajoutée avec succès.');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.unique'   => 'Cette catégorie existe déjà.',
        ]);

        $category->update(['name' => $request->name]);

        return back()->with('success', 'Catégorie modifiée avec succès.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer : des produits utilisent cette catégorie.');
        }

        $category->delete();
        return back()->with('success', 'Catégorie supprimée.');
    }
}