<?php

namespace App\Http\Controllers;

use App\Models\Abonnement;
use App\Services\ChariowService;
use Illuminate\Http\Request;

class AbonnementController extends Controller
{
    public function index(Request $request)
    {
        return view('abonnement', ['user' => $request->user()]);
    }

    public function activer(Request $request, ChariowService $chariow)
{
    $request->validate(['licence_key' => ['required', 'string']]);

    $resultat = $chariow->validerLicence($request->licence_key);

    if (!$resultat['valide']) {
        return back()->withErrors(['licence_key' => $resultat['message']]);
    }

    Abonnement::create([
        'user_id' => $request->user()->id,
        'type' => $resultat['type'],
        'montant' => $resultat['montant'],
        'debute_le' => now(),
        'expire_le' => now()->addDays($resultat['jours']),
        'statut' => 'actif',
    ]);

    return redirect()->route('dashboard')->with('status', 'Abonnement activé avec succès !');
}
}