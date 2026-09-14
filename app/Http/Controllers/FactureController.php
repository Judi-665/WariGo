<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\FactureLigne;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FactureController extends Controller
{
    /**
     * Retourne la limite de factures
     * selon le type d'abonnement.
     */
    private function limiteFacturesAbonnement($abonnement): int
    {
        $limites = [
            'hebdo'   => 5,
            '15j'     => 10,
            'mensuel' => 30,
            '3mois'   => 120,
        ];

        return $limites[$abonnement->type] ?? 0;
    }

    /**
     * Retourne les informations concernant
     * le quota de factures.
     */
    private function informationsQuota($user): array
    {
        $abonnement = $user->abonnementActif;

        /*
        |--------------------------------------------------------------------------
        | Abonnement payant actif
        |--------------------------------------------------------------------------
        */

        if ($abonnement) {

            $limite = $this->limiteFacturesAbonnement(
                $abonnement
            );

            /*
             * IMPORTANT :
             * On compte uniquement les factures
             * de CET abonnement.
             */
            $utilisees = $abonnement
                ->factures()
                ->count();

            $restantes = max(
                0,
                $limite - $utilisees
            );

            return [
                'abonnement' => $abonnement,
                'limite' => $limite,
                'utilisees' => $utilisees,
                'restantes' => $restantes,
                'acces' => true,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Essai gratuit
        |--------------------------------------------------------------------------
        */

        if ($user->estEnEssai()) {

            $limite = 2;

            /*
             * Comme ton système actuel d'essai n'est pas
             * enregistré dans abonnements, on conserve
             * le même fonctionnement que les PDF :
             * les factures d'essai sont identifiées
             * par user_id et la date de création du compte.
             */
            $utilisees = Facture::where(
                'user_id',
                $user->id
            )
                ->where(
                    'created_at',
                    '>=',
                    $user->created_at
                )
                ->count();

            $restantes = max(
                0,
                $limite - $utilisees
            );

            return [
                'abonnement' => null,
                'limite' => $limite,
                'utilisees' => $utilisees,
                'restantes' => $restantes,
                'acces' => true,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Aucun abonnement
        |--------------------------------------------------------------------------
        */

        return [
            'abonnement' => null,
            'limite' => 0,
            'utilisees' => 0,
            'restantes' => 0,
            'acces' => false,
        ];
    }

    /**
     * Afficher les factures.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $factures = Facture::where(
            'user_id',
            $user->id
        )
            ->with([
                'abonnement',
                'lignes',
            ])
            ->latest()
            ->paginate(10);

        $quota = $this->informationsQuota($user);

        return view('factures.index', [
            'factures' => $factures,
            'quota' => $quota,
        ]);
    }

    /**
     * Afficher le formulaire.
     */
    public function create(Request $request)
    {
        $user = $request->user();

        $quota = $this->informationsQuota($user);

        /*
         * Aucun accès.
         */
        if (!$quota['acces']) {
            return redirect()
                ->route('abonnement.index')
                ->with(
                    'status',
                    'Votre période d’accès est expirée. Veuillez activer un abonnement.'
                );
        }

        /*
         * Quota atteint.
         */
        if ($quota['restantes'] <= 0) {
            return redirect()
                ->route('factures.index')
                ->with(
                    'status',
                    "Vous avez atteint votre limite de {$quota['limite']} factures."
                );
        }

        return view('factures.create', [
            'quota' => $quota,
        ]);
    }

    /**
     * Enregistrer une nouvelle facture.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | Vérification du quota AVANT création
        |--------------------------------------------------------------------------
        */

        $quota = $this->informationsQuota($user);

        if (!$quota['acces']) {
            return redirect()
                ->route('abonnement.index')
                ->with(
                    'status',
                    'Votre période d’accès est expirée. Veuillez activer un abonnement.'
                );
        }

        if ($quota['restantes'] <= 0) {
            return redirect()
                ->route('factures.index')
                ->with(
                    'status',
                    "Vous avez atteint votre limite de {$quota['limite']} factures."
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'client_nom' => [
                'required',
                'string',
                'max:255',
            ],

            'client_telephone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'client_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'client_adresse' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'date_facture' => [
                'required',
                'date',
            ],

            'designation' => [
                'required',
                'array',
                'min:1',
            ],

            'designation.*' => [
                'required',
                'string',
                'max:255',
            ],

            'quantite' => [
                'required',
                'array',
                'min:1',
            ],

            'quantite.*' => [
                'required',
                'integer',
                'min:1',
            ],

            'prix_unitaire' => [
                'required',
                'array',
                'min:1',
            ],

            'prix_unitaire.*' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Création atomique
        |--------------------------------------------------------------------------
        */

        $facture = DB::transaction(function () use (
            $validated,
            $user,
            $quota
        ) {

            /*
             * Création initiale.
             */
            $facture = Facture::create([
                'user_id' => $user->id,

                'abonnement_id' =>
                    $quota['abonnement']?->id,

                'numero' => 'TEMP-' . uniqid(),

                'client_nom' =>
                    $validated['client_nom'],

                'client_telephone' =>
                    $validated['client_telephone'] ?? null,

                'client_email' =>
                    $validated['client_email'] ?? null,

                'client_adresse' =>
                    $validated['client_adresse'] ?? null,

                'date_facture' =>
                    $validated['date_facture'],

                'montant_total' => 0,

                'statut' => 'validee',
            ]);

            /*
             * Numéro officiel.
             */
            $numero = 'FAC-' .
                now()->format('Y') .
                '-' .
                str_pad(
                    $facture->id,
                    6,
                    '0',
                    STR_PAD_LEFT
                );

            $totalGeneral = 0;

            /*
             * Création des lignes.
             */
            foreach (
                $validated['designation']
                as $index => $designation
            ) {

                $quantite =
                    (int) $validated['quantite'][$index];

                $prixUnitaire =
                    (int) $validated['prix_unitaire'][$index];

                $total =
                    $quantite * $prixUnitaire;

                $totalGeneral += $total;

                FactureLigne::create([
                    'facture_id' =>
                        $facture->id,

                    'designation' =>
                        $designation,

                    'quantite' =>
                        $quantite,

                    'prix_unitaire' =>
                        $prixUnitaire,

                    'total' =>
                        $total,
                ]);
            }

            /*
             * Mise à jour du total et du numéro.
             */
            $facture->update([
                'numero' =>
                    $numero,

                'montant_total' =>
                    $totalGeneral,
            ]);

            return $facture;
        });

        return redirect()
            ->route(
                'factures.show',
                $facture
            )
            ->with(
                'status',
                'Facture créée avec succès.'
            );
    }

    /**
     * Afficher une facture.
     */
    public function show(
        Request $request,
        Facture $facture
    ) {
        abort_unless(
            $facture->user_id === $request->user()->id,
            403
        );

        $facture->load([
            'lignes',
            'abonnement',
        ]);

        return view('factures.show', [
            'facture' => $facture,
        ]);
    }

    /**
 * Générer et télécharger le PDF de la facture.
 */
public function pdf(
    Request $request,
    Facture $facture
) {
    $user = $request->user();

    /*
    |--------------------------------------------------------------------------
    | Vérifier que la facture appartient bien à l'utilisateur connecté
    |--------------------------------------------------------------------------
    */

    abort_unless(
        $facture->user_id === $user->id,
        403
    );

    /*
    |--------------------------------------------------------------------------
    | Charger les relations nécessaires
    |--------------------------------------------------------------------------
    */

    $facture->load([
        'lignes',
        'abonnement',
        'user',
    ]);

    /*
    |--------------------------------------------------------------------------
    | Génération du PDF
    |--------------------------------------------------------------------------
    */

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'factures.pdf',
        [
            'facture' => $facture,
            'user' => $user,
        ]
    );

    /*
    |--------------------------------------------------------------------------
    | Format
    |--------------------------------------------------------------------------
    */

    $pdf->setPaper(
        'A4',
        'portrait'
    );

    /*
    |--------------------------------------------------------------------------
    | Nom du fichier
    |--------------------------------------------------------------------------
    */

    $nomFichier =
        'facture-' .
        $facture->numero .
        '.pdf';

    /*
    |--------------------------------------------------------------------------
    | Téléchargement
    |--------------------------------------------------------------------------
    */

    return $pdf->download(
        $nomFichier
    );
}
}