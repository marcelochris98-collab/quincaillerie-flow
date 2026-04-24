<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL ne supporte pas la modification directe d'un ENUM
        // On utilise une requête brute
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'caissier', 'magasinier', 'comptable') NOT NULL DEFAULT 'caissier'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'caissier') NOT NULL DEFAULT 'caissier'");
    }
};