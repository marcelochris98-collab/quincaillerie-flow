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
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('restrict'); // Caissier
        $table->foreignId('client_id')->nullable()->constrained()->onDelete('set null');
        $table->decimal('total_amount', 10, 2);
        $table->decimal('amount_paid', 10, 2); // Montant reçu
        $table->decimal('change_due', 10, 2)->default(0); // Monnaie rendue
        $table->enum('payment_mode', ['cash', 'cheque', 'orange_money', 'mtn_money']);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
