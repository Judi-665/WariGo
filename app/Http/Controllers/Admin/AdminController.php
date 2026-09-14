<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Abonnement;
use App\Models\Facture;
use App\Models\Operation;
use App\Models\PdfExport;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * ================================================================
     * TABLEAU DE BORD ADMIN
     * ================================================================
     */
    public function dashboard()
    {
        $stats = $this->statistiquesUtilisateurs();

        /*
        |--------------------------------------------------------------------------
        | Revenus du mois
        |--------------------------------------------------------------------------
        */

        $revenuMois = Abonnement::whereMonth(
                'debute_le',
                now()->month
            )
            ->whereYear(
                'debute_le',
                now()->year
            )
            ->sum('montant');


        /*
        |--------------------------------------------------------------------------
        | Derniers inscrits
        |--------------------------------------------------------------------------
        */

        $recents = User::latest()
            ->limit(6)
            ->get();


        return view(
            'admin.dashboard',
            compact(
                'stats',
                'revenuMois',
                'recents'
            )
        );
    }


    /**
     * ================================================================
     * UTILISATEURS
     * ================================================================
     */
    public function utilisateurs(Request $request)
    {
        $recherche = $request->get('q');


        $utilisateurs = User::with('abonnements')

            ->when(
                $recherche,
                function ($query) use ($recherche) {

                    $query->where(function ($q) use ($recherche) {

                        $q->where(
                            'name',
                            'like',
                            "%{$recherche}%"
                        )

                        ->orWhere(
                            'boutique_nom',
                            'like',
                            "%{$recherche}%"
                        )

                        ->orWhere(
                            'telephone',
                            'like',
                            "%{$recherche}%"
                        )

                        ->orWhere(
                            'email',
                            'like',
                            "%{$recherche}%"
                        );

                    });

                }
            )

            ->latest()

            ->paginate(20)

            ->withQueryString();


        $stats = $this->statistiquesUtilisateurs();


        return view(
            'admin.utilisateurs',
            compact(
                'utilisateurs',
                'stats',
                'recherche'
            )
        );
    }


    /**
     * ================================================================
     * ABONNEMENTS
     * ================================================================
     */
    public function abonnements(Request $request)
    {
        $recherche = $request->get('q');


        $abonnements = Abonnement::with('user')

            ->when(
                $recherche,
                function ($query) use ($recherche) {

                    $query->whereHas(
                        'user',
                        function ($q) use ($recherche) {

                            $q->where(
                                'name',
                                'like',
                                "%{$recherche}%"
                            )

                            ->orWhere(
                                'boutique_nom',
                                'like',
                                "%{$recherche}%"
                            )

                            ->orWhere(
                                'email',
                                'like',
                                "%{$recherche}%"
                            )

                            ->orWhere(
                                'telephone',
                                'like',
                                "%{$recherche}%"
                            );

                        }
                    );

                }
            )

            ->latest('debute_le')

            ->paginate(20)

            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | Statistiques abonnements
        |--------------------------------------------------------------------------
        */

        $stats = [

            'total' => Abonnement::count(),

            'actifs' => Abonnement::where(
                    'statut',
                    'actif'
                )
                ->where(
                    'expire_le',
                    '>',
                    now()
                )
                ->count(),

            'expires' => Abonnement::where(
                    function ($q) {

                        $q->where(
                            'statut',
                            '!=',
                            'actif'
                        )

                        ->orWhere(
                            'expire_le',
                            '<=',
                            now()
                        );

                    }
                )->count(),

            'revenu_mois' => Abonnement::whereMonth(
                    'debute_le',
                    now()->month
                )
                ->whereYear(
                    'debute_le',
                    now()->year
                )
                ->sum('montant'),

            'revenu_total' => Abonnement::sum('montant'),

            'hebdo' => Abonnement::where(
                'type',
                'hebdo'
            )->count(),

            '15j' => Abonnement::where(
                'type',
                '15j'
            )->count(),

            'mensuel' => Abonnement::where(
                'type',
                'mensuel'
            )->count(),

            '3mois' => Abonnement::where(
                'type',
                '3mois'
            )->count(),
        ];


        return view(
            'admin.abonnements',
            compact(
                'abonnements',
                'stats',
                'recherche'
            )
        );
    }


    /**
     * ================================================================
     * ACTIVITÉ WariGo
     * ================================================================
     *
     * Cette page donne uniquement une vision statistique
     * de l'utilisation de la plateforme.
     *
     * Aucun détail commercial sensible des utilisateurs
     * n'est nécessaire ici.
     */
    public function activite()
    {
        /*
        |--------------------------------------------------------------------------
        | Opérations confirmées
        |--------------------------------------------------------------------------
        */

        $operationsConfirmees = Operation::confirmees();


        /*
        |--------------------------------------------------------------------------
        | Statistiques générales
        |--------------------------------------------------------------------------
        */

        $stats = [

            /*
             * Opérations
             */
            'operations' => (clone $operationsConfirmees)
                ->count(),

            'ventes' => (clone $operationsConfirmees)
                ->where(
                    'type',
                    'vente'
                )
                ->count(),

            'depenses' => (clone $operationsConfirmees)
                ->where(
                    'type',
                    'depense'
                )
                ->count(),


            /*
             * Montants globaux
             */
            'montant_ventes' => (clone $operationsConfirmees)
                ->where(
                    'type',
                    'vente'
                )
                ->sum('montant'),

            'montant_depenses' => (clone $operationsConfirmees)
                ->where(
                    'type',
                    'depense'
                )
                ->sum('montant'),


            /*
             * Factures
             */
            'factures' => Facture::count(),


            /*
             * PDF
             */
            'pdf' => PdfExport::count(),


            /*
             * IA
             */
            'operations_ia' => Operation::where(
                'statut_ia',
                'confirme'
            )->count(),


            /*
             * Saisie manuelle
             */
            'operations_manuelles' => Operation::where(
                'source',
                'manuel'
            )->count(),
        ];


        /*
        |--------------------------------------------------------------------------
        | Utilisateurs
        |--------------------------------------------------------------------------
        |
        | Un seul tableau par utilisateur.
        |
        | On ne montre PAS :
        | - les produits
        | - les clients de leurs factures
        | - leurs montants individuels
        | - le contenu de leurs opérations
        |
        */

        $utilisateurs = User::query()

            ->withCount([

                /*
                 * Toutes les opérations confirmées
                 */
                'operations as operations_count' => function ($query) {

                    $query->confirmees();

                },


                /*
                 * Ventes
                 */
                'operations as ventes_count' => function ($query) {

                    $query
                        ->confirmees()
                        ->where(
                            'type',
                            'vente'
                        );

                },


                /*
                 * Dépenses
                 */
                'operations as depenses_count' => function ($query) {

                    $query
                        ->confirmees()
                        ->where(
                            'type',
                            'depense'
                        );

                },


                /*
                 * Factures
                 */
                'factures as factures_count',


                /*
                 * Utilisation IA
                 */
                'operations as operations_ia_count' => function ($query) {

                    $query->where(
                        'statut_ia',
                        'confirme'
                    );

                },


                /*
                 * Exports PDF
                 */
                'pdfExports as pdf_count',

            ])


            /*
            |--------------------------------------------------------------------------
            | Seulement les utilisateurs ayant utilisé WariGo
            |--------------------------------------------------------------------------
            */

            ->where(function ($query) {

                $query

                    ->whereHas(
                        'operations',
                        function ($q) {
                            $q->confirmees();
                        }
                    )

                    ->orWhereHas(
                        'factures'
                    )

                    ->orWhereHas(
                        'pdfExports'
                    );

            })


            ->latest()

            ->paginate(20)

            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | Nombre d'utilisateurs ayant enregistré des opérations
        |--------------------------------------------------------------------------
        */

        $utilisateursActifs = User::whereHas(
            'operations',
            function ($query) {
                $query->confirmees();
            }
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Nombre d'utilisateurs ayant créé des factures
        |--------------------------------------------------------------------------
        */

        $utilisateursFactures = User::whereHas(
            'factures'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Nombre d'utilisateurs ayant généré des PDF
        |--------------------------------------------------------------------------
        */

        $utilisateursPDF = User::whereHas(
            'pdfExports'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Nombre d'utilisateurs ayant utilisé l'IA
        |--------------------------------------------------------------------------
        */

        $utilisateursIA = User::whereHas(
            'operations',
            function ($query) {

                $query->where(
                    'statut_ia',
                    'confirme'
                );

            }
        )->count();


        return view(
            'admin.activite',
            compact(
                'stats',
                'utilisateurs',
                'utilisateursActifs',
                'utilisateursFactures',
                'utilisateursPDF',
                'utilisateursIA'
            )
        );
    }


    /**
     * ================================================================
     * STATISTIQUES UTILISATEURS
     * ================================================================
     *
     * Méthode privée utilisée par le dashboard et la page utilisateurs.
     */
    private function statistiquesUtilisateurs(): array
    {
        return [

            /*
             * Total
             */
            'total' => User::count(),


            /*
             * Essais gratuits en cours
             */
            'en_essai' => User::where(
                'trial_ends_at',
                '>',
                now()
            )->count(),


            /*
             * Abonnements actuellement actifs
             */
            'actifs' => User::whereHas(
                'abonnements',
                function ($q) {

                    $q
                        ->where(
                            'statut',
                            'actif'
                        )
                        ->where(
                            'expire_le',
                            '>',
                            now()
                        );

                }
            )->count(),


            /*
             * Utilisateurs sans accès actif
             */
            'expires' => User::where(
                'trial_ends_at',
                '<=',
                now()
            )

            ->whereDoesntHave(
                'abonnements',
                function ($q) {

                    $q
                        ->where(
                            'statut',
                            'actif'
                        )
                        ->where(
                            'expire_le',
                            '>',
                            now()
                        );

                }
            )

            ->count(),
        ];
    }
}