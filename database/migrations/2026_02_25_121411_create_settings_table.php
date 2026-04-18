<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->string('shop_name')->default('Ma Quincaillerie');
        $table->string('address')->nullable();
        $table->string('phone')->nullable();
        $table->string('currency')->default('FCFA');
        $table->decimal('tax_rate', 5, 2)->default(0); // TVA en %
        $table->string('logo')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
