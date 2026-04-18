<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Liste des caissiers
    public function index()
    {
        $caissiers = User::where('role', 'caissier')->orderBy('name')->get();
        return view('users.index', compact('caissiers'));
    }

    // Créer un caissier
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'      => 'Le nom est obligatoire.',
            'email.required'     => 'L\'email est obligatoire.',
            'email.unique'       => 'Cet email est déjà utilisé.',
            'password.required'  => 'Le mot de passe est obligatoire.',
            'password.min'       => 'Le mot de passe doit faire au moins 8 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'caissier',
        ]);

        return back()->with('success', 'Caissier créé avec succès !');
    }

    // Modifier un caissier
    public function update(Request $request, User $user)
    {
        // Empêcher de modifier un admin
        if ($user->isAdmin()) {
            return back()->withErrors(['error' => 'Impossible de modifier un administrateur.']);
        }

        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'name.required'      => 'Le nom est obligatoire.',
            'email.unique'       => 'Cet email est déjà utilisé.',
            'password.min'       => 'Le mot de passe doit faire au moins 8 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        // Changer le mot de passe seulement si renseigné
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Caissier mis à jour avec succès !');
    }

    // Supprimer un caissier
    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return back()->withErrors(['error' => 'Impossible de supprimer un administrateur.']);
        }

        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => 'Impossible de supprimer votre propre compte.']);
        }

        $user->delete();
        return back()->with('success', 'Caissier supprimé avec succès !');
    }

    // Page changement mot de passe admin
    public function editPassword()
    {
        return view('users.password');
    }

    // Traitement changement mot de passe admin
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Saisissez votre mot de passe actuel.',
            'password.required'         => 'Le nouveau mot de passe est obligatoire.',
            'password.min'              => 'Le mot de passe doit faire au moins 8 caractères.',
            'password.confirmed'        => 'Les mots de passe ne correspondent pas.',
        ]);

        // Vérifier l'ancien mot de passe
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect.']);
        }

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Mot de passe modifié avec succès !');
    }
}