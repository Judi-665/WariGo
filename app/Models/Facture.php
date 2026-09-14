<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'abonnement_id',
        'numero',
        'client_nom',
        'client_telephone',
        'client_email',
        'client_adresse',
        'date_facture',
        'montant_total',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_facture' => 'date',
            'montant_total' => 'integer',
        ];
    }

    /**
     * Utilisateur propriétaire de la facture.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Abonnement ayant permis la création.
     */
    public function abonnement()
    {
        return $this->belongsTo(Abonnement::class);
    }

    /**
     * Lignes de la facture.
     */
    public function lignes()
    {
        return $this->hasMany(FactureLigne::class);
    }
}