<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();

            // Propriétaire de la facture
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Abonnement ayant permis la création
            // NULL uniquement pendant l'essai gratuit
            $table->foreignId('abonnement_id')
                ->nullable()
                ->constrained('abonnements')
                ->nullOnDelete();

            // Numéro unique de la facture
            $table->string('numero')->unique();

            // Informations client
            $table->string('client_nom');
            $table->string('client_telephone', 30)->nullable();
            $table->string('client_email')->nullable();
            $table->text('client_adresse')->nullable();

            // Informations facture
            $table->date('date_facture');
            $table->unsignedBigInteger('montant_total')->default(0);

            $table->enum('statut', [
                'validee',
                'annulee',
            ])->default('validee');

            $table->timestamps();

            $table->index([
                'user_id',
                'abonnement_id',
            ]);

            $table->index('date_facture');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};