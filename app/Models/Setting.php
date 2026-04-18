<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'shop_name', 'address', 'phone', 'currency', 'tax_rate', 'logo'
    ];

    // Récupérer les paramètres (toujours la première ligne)
    public static function getSettings()
    {
        return static::firstOrCreate([], [
            'shop_name' => 'Quincaillerie-Flow',
            'address'   => '',
            'phone'     => '',
            'currency'  => 'FCFA',
            'tax_rate'  => 0,
            'logo'      => null,
        ]);
    }
}