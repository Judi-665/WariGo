<?php

namespace App\Http\Controllers;

use App\Models\Operation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index(Request $request)
{
    $user = $request->user();

    $ventesJour = Operation::where('user_id', $user->id)->ventes()->duJour()->confirmees()->sum('montant');
    $depensesJour = Operation::where('user_id', $user->id)->depenses()->duJour()->confirmees()->sum('montant');

    $ventesSemaine = Operation::where('user_id', $user->id)->ventes()->deLaSemaine()->confirmees()->sum('montant');
    $depensesSemaine = Operation::where('user_id', $user->id)->depenses()->deLaSemaine()->confirmees()->sum('montant');

    $ventesMois = Operation::where('user_id', $user->id)->ventes()->duMois()->confirmees()->sum('montant');
    $depensesMois = Operation::where('user_id', $user->id)->depenses()->duMois()->confirmees()->sum('montant');

    $recentes = Operation::where('user_id', $user->id)
        ->confirmees()
        ->latest('date_operation')
        ->latest('id')
        ->limit(10)
        ->get();

    // --- Tableau détaillé filtrable ---
$periode = $request->get('periode', 'mois');
if (!in_array($periode, ['jour', 'semaine', 'mois'])) {
    $periode = 'mois';
}

$moisSelectionne = $request->get('mois'); // format "2026-07"

$requeteOperations = Operation::where('user_id', $user->id)->confirmees();

if ($periode === 'mois' && $moisSelectionne) {
    $requeteOperations->whereRaw("DATE_FORMAT(date_operation, '%Y-%m') = ?", [$moisSelectionne]);
} else {
    match ($periode) {
        'jour' => $requeteOperations->duJour(),
        'semaine' => $requeteOperations->deLaSemaine(),
        'mois' => $requeteOperations->duMois(),
    };
}

$operationsPeriode = $requeteOperations->orderByDesc('date_operation')->orderByDesc('id')->get();

$totalVentesPeriode = $operationsPeriode->where('type', 'vente')->sum('montant');
$totalDepensesPeriode = $operationsPeriode->where('type', 'depense')->sum('montant');

// Liste des mois où il y a eu de l'activité, pour le sélecteur d'archives
$moisDisponibles = Operation::where('user_id', $user->id)
    ->confirmees()
    ->selectRaw("DISTINCT DATE_FORMAT(date_operation, '%Y-%m') as ym")
    ->orderByDesc('ym')
    ->pluck('ym');

    $requeteOperations = Operation::where('user_id', $user->id)->confirmees();
    match ($periode) {
        'jour' => $requeteOperations->duJour(),
        'semaine' => $requeteOperations->deLaSemaine(),
        'mois' => $requeteOperations->duMois(),
    };
    $operationsPeriode = $requeteOperations->orderByDesc('date_operation')->orderByDesc('id')->get();

    $totalVentesPeriode = $operationsPeriode->where('type', 'vente')->sum('montant');
    $totalDepensesPeriode = $operationsPeriode->where('type', 'depense')->sum('montant');

    return view('dashboard', [
        'benefice_jour' => $ventesJour - $depensesJour,
        'ventes_jour' => $ventesJour,
        'depenses_jour' => $depensesJour,
        'benefice_semaine' => $ventesSemaine - $depensesSemaine,
        'benefice_mois' => $ventesMois - $depensesMois,
        'recentes' => $recentes,
        'periode' => $periode,
        'operations_periode' => $operationsPeriode,
        'total_ventes_periode' => $totalVentesPeriode,
        'total_depenses_periode' => $totalDepensesPeriode,
        'solde_periode' => $totalVentesPeriode - $totalDepensesPeriode,
        'mois_selectionne' => $moisSelectionne,
        'mois_disponibles' => $moisDisponibles,
    ]);
}

    public function storeOperation(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:vente,depense'],
            'produit' => ['nullable', 'string', 'max:255'],
            'quantite' => ['nullable', 'integer', 'min:1'],
            'montant' => ['required', 'integer', 'min:1'],
            'date_operation' => ['required', 'date'],
        ]);

        $request->user()->operations()->create([
            ...$validated,
            'source' => 'manuel',
        ]);

        return redirect()->route('dashboard')->with('status', 'Opération enregistrée.');
    }
}