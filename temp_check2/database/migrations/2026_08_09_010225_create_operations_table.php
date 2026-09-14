<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['vente', 'depense']);
            $table->string('produit')->nullable();
            $table->unsignedInteger('quantite')->nullable();
            $table->unsignedInteger('montant'); // en FCFA
            $table->date('date_operation');
            $table->enum('source', ['manuel', 'assistant_ia'])->default('manuel');
            $table->enum('statut_ia', ['en_attente', 'confirme'])->nullable();
            $table->timestamps();

            $table->index(['user_id', 'date_operation']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operations');
    }
};