<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crée la table des exports PDF.
     */
    public function up(): void
    {
        Schema::create('pdf_exports', function (Blueprint $table) {
            $table->id();

            // Utilisateur ayant généré le PDF
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Abonnement concerné.
            // NULL lorsque l'export est effectué pendant l'essai gratuit.
            $table->foreignId('abonnement_id')
                ->nullable()
                ->constrained('abonnements')
                ->nullOnDelete();

            // Type de bilan exporté :
            // jour, semaine, mois, trimestre, semestre,
            // année ou personnalisé.
            $table->string('type_bilan', 30);

            // Période réellement couverte par le PDF.
            $table->dateTime('periode_debut');
            $table->dateTime('periode_fin');

            $table->timestamps();

            // Accélère le comptage des exports d'un utilisateur.
            $table->index([
                'user_id',
                'abonnement_id',
            ]);

            // Utile pour les contrôles de quota par période.
            $table->index('created_at');
        });
    }

    /**
     * Supprime la table.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdf_exports');
    }
};