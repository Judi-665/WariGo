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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActifs(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('statut', 'actif')->where('expire_le', '>', now());
    }

    public function estExpire(): bool
    {
        return $this->expire_le->isPast();
    }
    public function dashboard()
{
    $stats = [
        'total' => User::count(),
        'en_essai' => User::where('trial_ends_at', '>', now())->count(),
        'actifs' => User::whereHas('abonnements', fn($q) => $q->where('statut', 'actif')->where('expire_le', '>', now()))->count(),
        'expires' => User::where('trial_ends_at', '<=', now())
            ->whereDoesntHave('abonnements', fn($q) => $q->where('statut', 'actif')->where('expire_le', '>', now()))
            ->count(),
    ];

    $revenuMois = Abonnement::where('statut', 'actif')
        ->whereMonth('debute_le', now()->month)
        ->whereYear('debute_le', now()->year)
        ->sum('montant');

    $recents = User::latest()->limit(6)->get();

    return view('admin.dashboard', compact('stats', 'revenuMois', 'recents'));
}
}