<?php

namespace App\Http\Controllers;

use App\Services\AssistantIaService;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function index()
    {
        return view('assistant');
    }

    public function analyser(Request $request, AssistantIaService $ia)
    {
        $request->validate(['message' => ['required', 'string', 'max:500']]);

        return response()->json($ia->analyserMessage($request->message));
    }

    public function confirmer(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:vente,depense'],
            'produit' => ['nullable', 'string', 'max:255'],
            'quantite' => ['nullable', 'integer', 'min:1'],
            'montant' => ['required', 'integer', 'min:1'],
            'date' => ['nullable', 'date'],
        ]);

        $request->user()->operations()->create([
            'type' => $validated['type'],
            'produit' => $validated['produit'] ?? null,
            'quantite' => $validated['quantite'] ?? null,
            'montant' => $validated['montant'],
            'date_operation' => $validated['date'] ?? now()->toDateString(),
            'source' => 'assistant_ia',
            'statut_ia' => 'confirme',
        ]);

        return response()->json(['success' => true]);
    }
}