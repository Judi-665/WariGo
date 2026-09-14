<?php

namespace App\Http\Controllers;

use App\Models\Abonnement;
use App\Services\ChariowService;
use Illuminate\Http\Request;

class AbonnementController extends Controller
{
    /**
     * Page des abonnements.
     *
     * Cette page reste accessible même si l'accès
     * de l'utilisateur a expiré afin qu'il puisse
     * renouveler son abonnement.
     */
    public function index(Request $request)
    {
        return view('abonnement', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Active une licence Chariow.
     */
    public function activer(
        Request $request,
        ChariowService $chariow
    ) {
        /*
         * Nettoyage de la clé reçue.
         */
        $request->merge([
            'licence_key' => trim(
                (string) $request->input('licence_key', '')
            ),
        ]);

        /*
         * Validation du formulaire.
         */
        $request->validate([
            'licence_key' => [
                'required',
                'string',
                'min:6',
            ],
        ]);

        /*
         * Vérification de la licence auprès de Chariow.
         */
        $resultat = $chariow->validerLicence(
            $request->licence_key
        );

        /*
         * Licence invalide.
         */
        if (!$resultat['valide']) {
            return back()
                ->withInput()
                ->withErrors([
                    'licence_key' => $resultat['message'],
                ]);
        }

        /*
         * Vérification des informations du produit.
         */
        if (
            !isset($resultat['type']) ||
            !isset($resultat['montant']) ||
            !isset($resultat['jours'])
        ) {
            return back()
                ->withErrors([
                    'licence_key' =>
                        'Les informations de cet abonnement sont incomplètes.',
                ]);
        }

        /*
         * Vérifier si l'utilisateur possède déjà
         * un abonnement local encore actif.
         */
        $abonnementExistant = $request
            ->user()
            ->abonnementActif;

        if ($abonnementExistant) {
            return back()
                ->withErrors([
                    'licence_key' =>
                        'Vous avez déjà un abonnement actif.',
                ]);
        }

        /*
         * Création de l'abonnement WariGo.
         */
        Abonnement::create([
            'user_id' => $request->user()->id,

            'type' => $resultat['type'],

            'montant' => $resultat['montant'],

            'debute_le' => now(),

            'expire_le' => now()->addDays(
                (int) $resultat['jours']
            ),

            'statut' => 'actif',
        ]);

        /*
         * L'abonnement payant devient immédiatement prioritaire.
         *
         * Si l'utilisateur avait encore plusieurs jours d'essai,
         * ceux-ci ne doivent plus être affichés.
         */
        $request->user()->update([
            'trial_ends_at' => null,
        ]);

        /*
         * Retour au dashboard.
         */
        return redirect()
            ->route('dashboard')
            ->with(
                'status',
                'Votre abonnement a été activé avec succès !'
            );
    }
}