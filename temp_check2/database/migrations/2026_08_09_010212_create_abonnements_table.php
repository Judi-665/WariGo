<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('abonnements', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->enum('type', ['hebdo', '15j', 'mensuel', '3mois']);
        $table->unsignedInteger('montant'); // en FCFA
        $table->dateTime('debute_le');
        $table->dateTime('expire_le');
        $table->enum('statut', ['actif', 'expire', 'en_attente'])->default('en_attente');
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('abonnements');
    }
};