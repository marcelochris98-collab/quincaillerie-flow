<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Principal
        User::create([
            'name'     => 'Administrateur',
            'email'    => 'admin@quincaillerie.com',
            'password' => Hash::make('admin1234'),
            'role'     => 'admin',
        ]);

        // Caissier de test
        User::create([
            'name'     => 'Caissier Test',
            'email'    => 'caissier@quincaillerie.com',
            'password' => Hash::make('caissier1234'),
            'role'     => 'caissier',
        ]);
    }
}