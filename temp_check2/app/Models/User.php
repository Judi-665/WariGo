<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'boutique_nom',
        'telephone',
        'email',
        'password',
        'trial_ends_at',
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

    public function abonnements()
    {
        return $this->hasMany(Abonnement::class);
    }

    public function operations()
    {
        return $this->hasMany(Operation::class);
    }

    public function abonnementActif()
    {
        return $this->hasOne(Abonnement::class)->where('statut', 'actif')->latest('expire_le');
    }

    public function estEnEssai(): bool
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    public function aAccesActif(): bool
    {
        return $this->estEnEssai() || $this->abonnementActif()->exists();
    }

    public function dateExpirationActuelle(): ?\Carbon\Carbon
{
    if ($this->estEnEssai()) {
        return $this->trial_ends_at;
    }

    $abonnement = $this->abonnementActif;

    return $abonnement?->expire_le;
}

public function joursAvantExpiration(): ?int
{
    $date = $this->dateExpirationActuelle();

    return $date ? now()->diffInDays($date, false) : null;
}
}