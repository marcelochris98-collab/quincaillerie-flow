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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->onDelete('restrict');
        $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null');
        $table->string('name');
        $table->string('reference')->unique(); // Référence unique
        $table->decimal('price_buy', 10, 2);
        $table->decimal('price_sell', 10, 2);
        $table->integer('quantity')->default(0);
        $table->integer('alert_threshold')->default(5); // Seuil alerte stock bas
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
