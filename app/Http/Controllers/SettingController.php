<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::getSettings();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string|max:100',
            'address'   => 'nullable|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'currency'  => 'required|string|max:10',
            'tax_rate'  => 'required|numeric|min:0|max:100',
            'logo'      => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'shop_name.required' => 'Le nom de la boutique est obligatoire.',
            'tax_rate.numeric'   => 'Le taux de TVA doit être un nombre.',
            'logo.image'         => 'Le logo doit être une image.',
            'logo.max'           => 'Le logo ne doit pas dépasser 2 Mo.',
        ]);

        $settings = Setting::getSettings();

        $data = $request->only(['shop_name', 'address', 'phone', 'currency', 'tax_rate']);

        // Upload logo
        if ($request->hasFile('logo')) {
            // Supprimer l'ancien logo
            if ($settings->logo && file_exists(public_path('storage/' . $settings->logo))) {
                unlink(public_path('storage/' . $settings->logo));
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        // Supprimer le logo
        if ($request->has('remove_logo') && $settings->logo) {
            if (file_exists(public_path('storage/' . $settings->logo))) {
                unlink(public_path('storage/' . $settings->logo));
            }
            $data['logo'] = null;
        }

        $settings->update($data);

        return back()->with('success', 'Paramètres mis à jour avec succès !');
    }
}