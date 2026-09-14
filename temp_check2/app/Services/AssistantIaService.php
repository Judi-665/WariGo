<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AssistantIaService
{
    protected string $model = 'gemini-flash-latest';

    public function analyserMessage(string $message): array
    {
        $apiKey = config('services.gemini.key');
        $aujourdhui = now()->format('Y-m-d');
        $hier = now()->subDay()->format('Y-m-d');

        $systemPrompt = <<<PROMPT
Tu es l'assistant comptable de Wari, une application pour commerçants béninois qui gèrent leurs ventes et dépenses en langage naturel.

La date d'aujourd'hui est {$aujourdhui}.

À partir du message du commerçant, extrait chaque opération (vente ou dépense) mentionnée.
Un message peut contenir plusieurs opérations.

Réponds UNIQUEMENT avec un objet JSON de cette forme exacte, sans aucun texte autour :

{
  "operations": [
    {
      "type": "vente ou depense",
      "produit": "nom du produit ou service, ou null si non précisé",
      "quantite": nombre entier ou null,
      "montant": nombre entier en FCFA (obligatoire),
      "date": "YYYY-MM-DD, déduite du message ou {$aujourdhui} par défaut"
    }
  ],
  "clarification": "une question courte en français si une info essentielle manque (surtout le montant), sinon null"
}

Règles strictes :
- N'invente JAMAIS un montant. Si le montant d'une opération n'est pas clair, mets "operations" à un tableau vide et pose la question dans "clarification".
- "quantite" et "produit" peuvent être null si vraiment absents, mais essaie de les déduire du contexte.
- Si le message ne parle d'aucune opération financière, retourne "operations": [] et une "clarification" en vouvoyant l'utilisateur qui explique que rien n'a été trouvé.
- Ne mets jamais de texte, d'explication ou de markdown en dehors de ce JSON.

Exemples :

Message : "J'ai vendu 3 chemises à 5000 F et j'ai payé 2000 F de transport"
Réponse : {"operations":[{"type":"vente","produit":"chemises","quantite":3,"montant":5000,"date":"{$aujourdhui}"},{"type":"depense","produit":"transport","quantite":null,"montant":2000,"date":"{$aujourdhui}"}],"clarification":null}

Message : "j'ai vendu des trucs aujourd'hui"
Réponse : {"operations":[],"clarification":"Quel montant avez-vous encaissé pour cette vente ?"}

Message : "achat de sacs hier, 15000"
Réponse : {"operations":[{"type":"depense","produit":"sacs","quantite":null,"montant":15000,"date":"{$hier}"}],"clarification":null}
PROMPT;

        $response = Http::timeout(20)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$apiKey}",
            [
                'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
                'contents' => [['role' => 'user', 'parts' => [['text' => $message]]]],
                'generationConfig' => [
                    'response_mime_type' => 'application/json',
                    'temperature' => 0.1,
                ],
            ]
        );

        if ($response->failed()) {
            Log::error('Echec appel Gemini', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return ['erreur' => true, 'message' => "L'assistant n'a pas pu traiter votre  message. Réessayez ou enregistrez manuellement."];
        }

        $texte = data_get($response->json(), 'candidates.0.content.parts.0.text');
        $donnees = json_decode($texte, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($donnees) || !array_key_exists('operations', $donnees)) {
            Log::error('Reponse Gemini non conforme', ['texte' => $texte]);
            return ['erreur' => true, 'message' => "Réponse inattendue de l'assistant. Réessaie."];
        }

        return $donnees;
    }
}