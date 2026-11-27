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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('release_id')->constrained()->cascadeOnDelete();
        $table->string('network'); // M-Pesa, Airtel, Orange, Afrimoney
        $table->string('sender_phone'); // Numéro qui a envoyé l'argent
        $table->string('mpesa_reference')->unique(); // ID du SMS reçu (empêche les doublons)
        $table->decimal('amount_usd', 8, 2);
        $table->string('status')->default('pending'); // pending, approved, rejected
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
