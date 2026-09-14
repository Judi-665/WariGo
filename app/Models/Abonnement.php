<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Abonnement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'montant',
        'debute_le',
        'expire_le',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'debute_le' => 'datetime',
            'expire_le' => 'datetime',
        ];
    }

    /**
     * Utilisateur propriétaire de l'abonnement.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Abonnements réellement actifs.
     */
    public function scopeActifs($query)
    {
        return $query
            ->where('statut', 'actif')
            ->where('expire_le', '>', now());
    }

    /**
     * Vérifie si l'abonnement est expiré.
     */
    public function estExpire(): bool
    {
        return !$this->expire_le || $this->expire_le->isPast();
    }

    /**
     * Vérifie si l'abonnement est actuellement actif.
     */
    public function estActif(): bool
    {
        return $this->statut === 'actif'
            && $this->expire_le
            && $this->expire_le->isFuture();
    }

    public function pdfExports()
{
    return $this->hasMany(PdfExport::class);
}

public function factures()
{
    return $this->hasMany(Facture::class);
}
}