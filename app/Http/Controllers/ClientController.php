<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
//afficher la liste des client 
{
    public function index()
    {
        $clients = Client::orderBy('name')->get();
        return view('clients.index', compact('clients'));
    }
//  enregistrer un client 
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:150',
            'phone' => 'nullable|string|max:20',
            'type'  => 'required|in:fidele,passager',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'type.required' => 'Le type est obligatoire.',
        ]);

        Client::create($request->only(['name', 'phone', 'type']));

        return back()->with('success', 'Client ajouté avec succès.');
    }
    // mettre a jour un client dans la base de données 

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name'  => 'required|string|max:150',
            'phone' => 'nullable|string|max:20',
            'type'  => 'required|in:fidele,passager',
        ]);

        $client->update($request->only(['name', 'phone', 'type']));

        return back()->with('success', 'Client modifié avec succès.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return back()->with('success', 'Client supprimé.');
    }
}