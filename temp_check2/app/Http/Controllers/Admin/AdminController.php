<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Abonnement;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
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

    public function utilisateurs(Request $request)
    {
        $recherche = $request->get('q');

        $utilisateurs = User::with('abonnements')
            ->when($recherche, function ($query) use ($recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('name', 'like', "%{$recherche}%")
                      ->orWhere('boutique_nom', 'like', "%{$recherche}%")
                      ->orWhere('telephone', 'like', "%{$recherche}%")
                      ->orWhere('email', 'like', "%{$recherche}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => User::count(),
            'en_essai' => User::where('trial_ends_at', '>', now())->count(),
            'actifs' => User::whereHas('abonnements', fn($q) => $q->where('statut', 'actif')->where('expire_le', '>', now()))->count(),
            'expires' => User::where('trial_ends_at', '<=', now())
                ->whereDoesntHave('abonnements', fn($q) => $q->where('statut', 'actif')->where('expire_le', '>', now()))
                ->count(),
        ];

        return view('admin.utilisateurs', compact('utilisateurs', 'stats', 'recherche'));
    }
}