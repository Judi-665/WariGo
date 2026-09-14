<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PdfExport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'abonnement_id',
        'type_bilan',
        'periode_debut',
        'periode_fin',
    ];

    protected function casts(): array
    {
        return [
            'periode_debut' => 'datetime',
            'periode_fin' => 'datetime',
        ];
    }

    /**
     * Utilisateur ayant généré l'export.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Abonnement associé à l'export.
     */
    public function abonnement()
    {
        return $this->belongsTo(Abonnement::class);
    }
}