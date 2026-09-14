<?php

namespace App\Http\Controllers;

use App\Models\Operation;
use App\Models\PdfExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BilanController extends Controller
{
    /**
     * Types de bilans autorisés.
     */
    private function typesAutorises(): array
    {
        return [
            'journalier',
            'hebdomadaire',
            'mensuel',
            'trimestriel',
            'semestriel',
            'annuel',
            'personnalise',
        ];
    }


    /**
     * Retourne la limite PDF correspondant à l'abonnement.
     */
    private function limitePdfAbonnement($abonnement): int
    {
        $limites = [
            'hebdo'   => 10,
            '15j'     => 20,
            'mensuel' => 40,
            '3mois'   => 120,
        ];

        return $limites[$abonnement->type] ?? 10;
    }


    /**
     * Détermine les informations de quota PDF.
     */
    private function informationsQuota($user): array
    {
        $abonnement = $user->abonnementActif;

        /*
        |--------------------------------------------------------------------------
        | Abonnement actif
        |--------------------------------------------------------------------------
        */

        if ($abonnement) {

            $limitePdf = $this->limitePdfAbonnement($abonnement);

            /*
             * Le quota commence à la date de début
             * de l'abonnement actuel.
             */
            $periodeLimite = $abonnement->debute_le;

            /*
             * Si debute_le est vide pour une raison quelconque,
             * on utilise created_at comme sécurité.
             */
            if (!$periodeLimite) {
                $periodeLimite = $abonnement->created_at;
            }

            $exportsUtilises = PdfExport::where('user_id', $user->id)
                ->where('created_at', '>=', $periodeLimite)
                ->count();

            $exportsRestants = max(
                0,
                $limitePdf - $exportsUtilises
            );

            return [
                'abonnement' => $abonnement,
                'limite_pdf' => $limitePdf,
                'exports_utilises' => $exportsUtilises,
                'exports_restants' => $exportsRestants,
                'acces' => true,
                'periode_limite' => $periodeLimite,
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Essai gratuit
        |--------------------------------------------------------------------------
        */

        if ($user->estEnEssai()) {

            /*
             * Essai gratuit :
             * 3 exports PDF maximum.
             */
            $limitePdf = 3;

            /*
             * Le quota commence au début
             * de la création du compte.
             */
            $periodeLimite = $user->created_at;

            $exportsUtilises = PdfExport::where('user_id', $user->id)
                ->where('created_at', '>=', $periodeLimite)
                ->count();

            $exportsRestants = max(
                0,
                $limitePdf - $exportsUtilises
            );

            return [
                'abonnement' => null,
                'limite_pdf' => $limitePdf,
                'exports_utilises' => $exportsUtilises,
                'exports_restants' => $exportsRestants,
                'acces' => true,
                'periode_limite' => $periodeLimite,
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Aucun abonnement / essai expiré
        |--------------------------------------------------------------------------
        */

        return [
            'abonnement' => null,
            'limite_pdf' => 0,
            'exports_utilises' => 0,
            'exports_restants' => 0,
            'acces' => false,
            'periode_limite' => null,
        ];
    }


    /**
     * Retourne "de " ou "d'" selon que le texte commence
     * par une voyelle (ex : "d'août", "d'avril", "d'octobre")
     * ou une consonne (ex : "de janvier", "de mars").
     */
    private function articleDevant(string $texte): string
    {
        $premiereLettre = mb_strtolower(
            mb_substr($texte, 0, 1)
        );

        $voyelles = ['a', 'e', 'i', 'o', 'u', 'h'];

        return in_array($premiereLettre, $voyelles)
            ? "d'"
            : 'de ';
    }


    /**
     * Détermine la période du bilan.
     */
    private function determinerPeriode(Request $request): array
    {
        /*
        |--------------------------------------------------------------------------
        | Forcer le locale français pour toutes les dates
        | générées via translatedFormat() ci-dessous.
        |--------------------------------------------------------------------------
        */

        Carbon::setLocale('fr');

        $aujourdHui = Carbon::today();

        $type = $request->get('type', 'mensuel');

        if (!in_array($type, $this->typesAutorises())) {
            $type = 'mensuel';
        }

        /*
        |--------------------------------------------------------------------------
        | Paramètres
        |--------------------------------------------------------------------------
        */

        $date = $request->get('date');

        $mois = $request->get('mois');

        $annee = $request->get(
            'annee',
            $aujourdHui->year
        );

        $trimestre = $request->get(
            'trimestre',
            1
        );

        $semestre = $request->get(
            'semestre',
            1
        );

        $dateDebut = $request->get(
            'date_debut'
        );

        $dateFin = $request->get(
            'date_fin'
        );


        /*
        |--------------------------------------------------------------------------
        | Variables période
        |--------------------------------------------------------------------------
        */

        $debut = null;
        $fin = null;
        $titrePeriode = '';


        /*
        |--------------------------------------------------------------------------
        | Journalier
        |--------------------------------------------------------------------------
        */

        switch ($type) {

            case 'journalier':

                $dateChoisie = $date
                    ? Carbon::parse($date)
                    : $aujourdHui->copy();

                $debut = $dateChoisie
                    ->copy()
                    ->startOfDay();

                $fin = $dateChoisie
                    ->copy()
                    ->endOfDay();

                $titrePeriode =
                    'Bilan du ' .
                    $dateChoisie->translatedFormat('d F Y');

                break;


            /*
            |--------------------------------------------------------------------------
            | Hebdomadaire
            |--------------------------------------------------------------------------
            */

            case 'hebdomadaire':

                $dateChoisie = $date
                    ? Carbon::parse($date)
                    : $aujourdHui->copy();

                $debut = $dateChoisie
                    ->copy()
                    ->startOfWeek(Carbon::MONDAY);

                $fin = $dateChoisie
                    ->copy()
                    ->endOfWeek(Carbon::SUNDAY);

                $titrePeriode =
                    'Semaine du ' .
                    $debut->translatedFormat('d F Y') .
                    ' au ' .
                    $fin->translatedFormat('d F Y');

                break;


            /*
            |--------------------------------------------------------------------------
            | Mensuel
            |--------------------------------------------------------------------------
            */

            case 'mensuel':

                if (
                    $mois &&
                    preg_match('/^\d{4}-\d{2}$/', $mois)
                ) {
                    $dateChoisie =
                        Carbon::createFromFormat(
                            'Y-m',
                            $mois
                        );
                } else {
                    $dateChoisie =
                        $aujourdHui->copy();
                }

                $debut = $dateChoisie
                    ->copy()
                    ->startOfMonth();

                $fin = $dateChoisie
                    ->copy()
                    ->endOfMonth();

                $nomMoisAnnee =
                    $dateChoisie->translatedFormat('F Y');

                $titrePeriode =
                    'Bilan ' .
                    $this->articleDevant($nomMoisAnnee) .
                    $nomMoisAnnee;

                break;


            /*
            |--------------------------------------------------------------------------
            | Trimestriel
            |--------------------------------------------------------------------------
            */

            case 'trimestriel':

                $annee = (int) $annee;

                $trimestre = max(
                    1,
                    min(
                        4,
                        (int) $trimestre
                    )
                );

                $moisDebut =
                    (($trimestre - 1) * 3) + 1;

                $debut = Carbon::create(
                    $annee,
                    $moisDebut,
                    1
                )->startOfMonth();

                $fin = $debut
                    ->copy()
                    ->addMonths(2)
                    ->endOfMonth();

                $titrePeriode =
                    $trimestre === 1
                        ? '1er trimestre ' . $annee
                        : $trimestre . 'e trimestre ' . $annee;

                break;


            /*
            |--------------------------------------------------------------------------
            | Semestriel
            |--------------------------------------------------------------------------
            */

            case 'semestriel':

                $annee = (int) $annee;

                $semestre = max(
                    1,
                    min(
                        2,
                        (int) $semestre
                    )
                );

                $moisDebut =
                    $semestre === 1
                        ? 1
                        : 7;

                $debut = Carbon::create(
                    $annee,
                    $moisDebut,
                    1
                )->startOfMonth();

                $fin = $debut
                    ->copy()
                    ->addMonths(5)
                    ->endOfMonth();

                $titrePeriode =
                    $semestre === 1
                        ? '1er semestre ' . $annee
                        : '2e semestre ' . $annee;

                break;


            /*
            |--------------------------------------------------------------------------
            | Annuel
            |--------------------------------------------------------------------------
            */

            case 'annuel':

                $annee = (int) $annee;

                $debut = Carbon::create(
                    $annee,
                    1,
                    1
                )->startOfYear();

                $fin = Carbon::create(
                    $annee,
                    12,
                    31
                )->endOfYear();

                $titrePeriode =
                    'Bilan annuel ' . $annee;

                break;


            /*
            |--------------------------------------------------------------------------
            | Personnalisé
            |--------------------------------------------------------------------------
            */

            case 'personnalise':

                if ($dateDebut && $dateFin) {

                    $debut = Carbon::parse(
                        $dateDebut
                    )->startOfDay();

                    $fin = Carbon::parse(
                        $dateFin
                    )->endOfDay();

                    /*
                     * Si l'utilisateur saisit les dates
                     * dans le mauvais ordre, on les inverse.
                     */
                    if ($debut->gt($fin)) {

                        [$debut, $fin] =
                            [$fin, $debut];
                    }

                    $titrePeriode =
                        'Du ' .
                        $debut->translatedFormat('d F Y') .
                        ' au ' .
                        $fin->translatedFormat('d F Y');

                } else {

                    $debut =
                        $aujourdHui
                            ->copy()
                            ->startOfDay();

                    $fin =
                        $aujourdHui
                            ->copy()
                            ->endOfDay();

                    $titrePeriode =
                        'Période personnalisée';
                }

                break;
        }


        return [
            'type' => $type,

            'date' => $date,

            'mois' => $mois,

            'annee' => $annee,

            'trimestre' => $trimestre,

            'semestre' => $semestre,

            'date_debut' => $dateDebut,

            'date_fin' => $dateFin,

            'debut' => $debut,

            'fin' => $fin,

            'titre' => $titrePeriode,
        ];
    }


    /**
     * Récupère les opérations d'une période.
     */
    private function recupererOperations(
        $user,
        Carbon $debut,
        Carbon $fin,
        bool $ordreCroissant = false
    ) {
        $query = Operation::where(
            'user_id',
            $user->id
        )
            ->confirmees()
            ->whereBetween(
                'date_operation',
                [$debut, $fin]
            );

        if ($ordreCroissant) {

            $query
                ->orderBy('date_operation')
                ->orderBy('id');

        } else {

            $query
                ->orderByDesc('date_operation')
                ->orderByDesc('id');
        }

        return $query->get();
    }


    /**
     * Construit les données statistiques.
     */
    private function construireBilan(
        array $periode,
        $operations
    ): array {

        /*
        |--------------------------------------------------------------------------
        | Forcer le locale français (répartition mensuelle
        | utilise aussi translatedFormat()).
        |--------------------------------------------------------------------------
        */

        Carbon::setLocale('fr');

        $type = $periode['type'];

        /*
        |--------------------------------------------------------------------------
        | Totaux
        |--------------------------------------------------------------------------
        */

        $ventes = $operations
            ->where('type', 'vente')
            ->sum('montant');

        $depenses = $operations
            ->where('type', 'depense')
            ->sum('montant');

        $benefice =
            $ventes - $depenses;

        $nombreVentes = $operations
            ->where('type', 'vente')
            ->count();

        $nombreDepenses = $operations
            ->where('type', 'depense')
            ->count();

        $nombreOperations =
            $operations->count();


        /*
        |--------------------------------------------------------------------------
        | Répartition mensuelle
        |--------------------------------------------------------------------------
        */

        $repartitionMensuelle =
            collect();

        if (
            in_array(
                $type,
                [
                    'trimestriel',
                    'semestriel',
                    'annuel',
                ]
            )
        ) {

            $moisCourant =
                $periode['debut']
                    ->copy()
                    ->startOfMonth();

            while (
                $moisCourant->lte(
                    $periode['fin']
                )
            ) {

                $ym =
                    $moisCourant->format('Y-m');

                $operationsMois =
                    $operations->filter(
                        function ($operation) use ($ym) {

                            return Carbon::parse(
                                $operation->date_operation
                            )->format('Y-m') === $ym;
                        }
                    );

                $ventesMois =
                    $operationsMois
                        ->where('type', 'vente')
                        ->sum('montant');

                $depensesMois =
                    $operationsMois
                        ->where('type', 'depense')
                        ->sum('montant');

                $repartitionMensuelle->push([
                    'mois' =>
                        $moisCourant
                            ->translatedFormat('F'),

                    'ventes' =>
                        $ventesMois,

                    'depenses' =>
                        $depensesMois,

                    'benefice' =>
                        $ventesMois - $depensesMois,

                    'nombre_operations' =>
                        $operationsMois->count(),
                ]);

                $moisCourant->addMonth();
            }
        }


        return [
            'titre' =>
                $periode['titre'],

            'type' =>
                $type,

            'debut' =>
                $periode['debut'],

            'fin' =>
                $periode['fin'],

            'ventes' =>
                $ventes,

            'depenses' =>
                $depenses,

            'benefice' =>
                $benefice,

            'nombre_ventes' =>
                $nombreVentes,

            'nombre_depenses' =>
                $nombreDepenses,

            'nombre_operations' =>
                $nombreOperations,

            'operations' =>
                $operations,

            'repartition_mensuelle' =>
                $repartitionMensuelle,
        ];
    }


    /**
     * Afficher le bilan.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | Déterminer la période
        |--------------------------------------------------------------------------
        */

        $periode =
            $this->determinerPeriode($request);


        /*
        |--------------------------------------------------------------------------
        | Récupérer les opérations confirmées
        |--------------------------------------------------------------------------
        */

        $operations =
            $this->recupererOperations(
                $user,
                $periode['debut'],
                $periode['fin']
            );


        /*
        |--------------------------------------------------------------------------
        | Construire le bilan
        |--------------------------------------------------------------------------
        */

        $bilan =
            $this->construireBilan(
                $periode,
                $operations
            );


        /*
        |--------------------------------------------------------------------------
        | Informations quota PDF
        |--------------------------------------------------------------------------
        */

        $quota =
            $this->informationsQuota($user);


        /*
        |--------------------------------------------------------------------------
        | Affichage
        |--------------------------------------------------------------------------
        */

        return view(
            'bilan',
            [
                'bilan' =>
                    $bilan,

                'type' =>
                    $periode['type'],

                'date' =>
                    $periode['date'],

                'mois' =>
                    $periode['mois'],

                'annee' =>
                    $periode['annee'],

                'trimestre' =>
                    $periode['trimestre'],

                'semestre' =>
                    $periode['semestre'],

                'date_debut' =>
                    $periode['date_debut'],

                'date_fin' =>
                    $periode['date_fin'],

                /*
                |--------------------------------------------------------------------------
                | Variables utilisées dans bilan.blade.php
                |--------------------------------------------------------------------------
                */

                'exports_utilises' =>
                    $quota['exports_utilises'],

                'limite_pdf' =>
                    $quota['limite_pdf'],

                'exports_restants' =>
                    $quota['exports_restants'],
            ]
        );
    }


    /**
     * Générer le PDF du bilan.
     */
    public function pdf(Request $request)
    {
        $user = $request->user();


        /*
        |--------------------------------------------------------------------------
        | Vérifier le quota PDF
        |--------------------------------------------------------------------------
        */

        $quota =
            $this->informationsQuota($user);


        /*
        |--------------------------------------------------------------------------
        | Aucun accès
        |--------------------------------------------------------------------------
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
        |--------------------------------------------------------------------------
        | Limite atteinte
        |--------------------------------------------------------------------------
        */

        if (
            $quota['exports_utilises']
            >=
            $quota['limite_pdf']
        ) {

            return redirect()
                ->route(
                    'bilan.index',
                    $request->query()
                )
                ->with(
                    'status',
                    "Vous avez atteint votre limite de {$quota['limite_pdf']} exports PDF pour cette période."
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Déterminer la période
        |--------------------------------------------------------------------------
        */

        $periode =
            $this->determinerPeriode($request);


        /*
        |--------------------------------------------------------------------------
        | Récupérer les opérations
        |--------------------------------------------------------------------------
        */

        $operations =
            $this->recupererOperations(
                $user,
                $periode['debut'],
                $periode['fin'],
                true
            );


        /*
        |--------------------------------------------------------------------------
        | Construire le bilan
        |--------------------------------------------------------------------------
        */

        $bilan =
            $this->construireBilan(
                $periode,
                $operations
            );


        /*
        |--------------------------------------------------------------------------
        | Générer le PDF
        |--------------------------------------------------------------------------
        */

        $pdf =
            Pdf::loadView(
                'bilan-pdf',
                [
                    'bilan' =>
                        $bilan,

                    'user' =>
                        $user,
                ]
            );


        $pdf->setPaper(
            'A4',
            'portrait'
        );


        /*
        |--------------------------------------------------------------------------
        | Enregistrer l'export
        |--------------------------------------------------------------------------
        |
        | IMPORTANT :
        | La table pdf_exports possède :
        |
        | user_id
        | abonnement_id
        | type_bilan
        | periode_debut
        | periode_fin
        | created_at
        | updated_at
        |
        | On n'utilise donc PAS exported_at.
        |
        */

        PdfExport::create([
            'user_id' =>
                $user->id,

            'abonnement_id' =>
                $quota['abonnement']?->id,

            'type_bilan' =>
                $periode['type'],

            'periode_debut' =>
                $periode['debut'],

            'periode_fin' =>
                $periode['fin'],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Nom du fichier
        |--------------------------------------------------------------------------
        */

        $nomFichier =
            'bilan-' .
            $periode['type'] .
            '-' .
            now()->format('Y-m-d-His') .
            '.pdf';


        /*
        |--------------------------------------------------------------------------
        | Télécharger
        |--------------------------------------------------------------------------
        */

        return $pdf->download(
            $nomFichier
        );
    }
}