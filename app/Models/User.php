<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\PdfExport;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\VerifyEmailNotification;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'boutique_nom',
        'telephone',
        'email',
        'password',
        'trial_ends_at',
        'email_verification_required',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'trial_ends_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Tous les abonnements de l'utilisateur.
     */
    public function abonnements()
    {
        return $this->hasMany(Abonnement::class);
    }

    /**
     * Toutes les opérations de l'utilisateur.
     */
    public function operations()
    {
        return $this->hasMany(Operation::class);
    }


    public function pdfExports()
{
    return $this->hasMany(PdfExport::class);
}

    /**
     * Retourne l'abonnement actuellement actif.
     *
     * Un abonnement est considéré comme actif uniquement si :
     * - son statut est "actif"
     * - sa date d'expiration n'est pas dépassée
     */
    public function abonnementActif()
    {
        return $this->hasOne(Abonnement::class)
            ->where('statut', 'actif')
            ->where('expire_le', '>', now())
            ->latest('expire_le');
    }

    /**
     * Vérifie si l'utilisateur est encore dans sa période d'essai.
     */
    public function estEnEssai(): bool
    {
        return $this->trial_ends_at !== null
            && $this->trial_ends_at->isFuture();
    }

    /**
     * Vérifie si l'utilisateur dispose actuellement d'un accès.
     *
     * Priorité :
     * 1. Abonnement actif
     * 2. Essai gratuit encore valide
     */
    public function aAccesActif(): bool
    {
        if ($this->abonnementActif()->exists()) {
            return true;
        }

        return $this->estEnEssai();
    }

    /**
     * Retourne la date d'expiration actuellement pertinente.
     *
     * L'abonnement payant est prioritaire sur l'essai gratuit.
     */
    public function dateExpirationActuelle(): ?\Carbon\Carbon
    {
        $abonnement = $this->abonnementActif;

        if ($abonnement) {
            return $abonnement->expire_le;
        }

        if ($this->estEnEssai()) {
            return $this->trial_ends_at;
        }

        return null;
    }

    /**
     * Nombre de jours avant expiration.
     *
     * Retourne :
     * - un nombre positif si l'accès est encore valide
     * - 0 ou une valeur négative si expiré
     * - null si aucune période n'est définie
     */
    public function joursAvantExpiration(): ?int
    {
        $date = $this->dateExpirationActuelle();

        if (!$date) {
            return null;
        }

        return now()->diffInDays($date, false);
    }

    public function factures()
{
    return $this->hasMany(Facture::class);
}

public function sendEmailVerificationNotification(): void
{
    $this->notify(new VerifyEmailNotification());
}

public function sendPasswordResetNotification($token): void
{
    $this->notify(new ResetPasswordNotification($token));
}

}