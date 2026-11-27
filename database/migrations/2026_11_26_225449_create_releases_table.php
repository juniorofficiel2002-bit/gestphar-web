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
    Schema::create('releases', function (Blueprint $table) {
        $table->id();
        $table->string('version'); // ex: v1.0.0
        $table->string('title');   // ex: GESTPHAR Édition Hors-Ligne
        $table->text('changelog')->nullable();
        $table->decimal('price_usd', 8, 2);
        $table->string('r2_file_path'); // Nom du fichier dans Cloudflare R2 (ex: gestphar-v1.exe)
        $table->string('sha256_hash')->nullable();
        $table->boolean('is_published')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('releases');
    }
};
