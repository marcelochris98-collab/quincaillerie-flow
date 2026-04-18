<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users (firstOrCreate évite les doublons)
        User::firstOrCreate(
            ['email' => 'admin@quincaillerie.com'],
            [
                'name'     => 'Administrateur',
                'password' => Hash::make('admin1234'),
                'role'     => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'caissier@quincaillerie.com'],
            [
                'name'     => 'Caissier Test',
                'password' => Hash::make('caissier1234'),
                'role'     => 'caissier',
            ]
        );

        // Catégories de base
        $categories = ['Plomberie', 'Électricité', 'Construction', 'Outillage', 'Peinture'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat]);
        }
    }
}