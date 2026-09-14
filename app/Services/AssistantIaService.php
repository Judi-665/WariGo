<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AssistantIaService
{
    /**
     * Modèle Gemini utilisé par WariGo.
     */
    protected string $model = 'gemini-3.5-flash-lite';

    /**
     * Analyse un message du commerçant.
     */
    public function analyserMessage(string $message): array
    {
        $apiKey = config('services.gemini.key');

        if (empty($apiKey)) {
            Log::error('Clé API Gemini absente.');

            return [
                'erreur' => true,
                'message' => "L'assistant IA n'est pas correctement configuré."
            ];
        }

        $aujourdhui = now()->format('Y-m-d');
        $hier = now()->subDay()->format('Y-m-d');

        /*
        |--------------------------------------------------------------------------
        | Prompt système
        |--------------------------------------------------------------------------
        */

        $systemPrompt = <<<PROMPT
Tu es l'assistant comptable intelligent de WariGo.

WariGo est une application destinée aux commerçants béninois.
Le commerçant peut écrire ses ventes et dépenses naturellement, sans avoir besoin d'utiliser une formulation particulière.

La date d'aujourd'hui est {$aujourdhui}.
La date d'hier est {$hier}.

Ton rôle est d'analyser précisément le message et d'identifier toutes les opérations financières mentionnées.

IMPORTANT :
Tu dois comprendre plusieurs formulations possibles.

Exemples de ventes :

- "j'ai vendu 3 sacs à 5000"
- "vente 5 sacs de 3000"
- "5 sacs vendu à 15000"
- "j'ai fait 15000 sur 5 sacs"
- "3 chemises à 5000"
- "vente de 2 pantalons pour 12000"
- "j'ai vendu un sac 5000"
- "5 sacs vendus pour 15000"
- "vente sacs 15000"
- "j'ai encaissé 10000 pour des chaussures"

Le mot "vente" n'est PAS obligatoire.

Exemples de dépenses :

- "j'ai payé 2000 de transport"
- "transport 2000"
- "dépense transport 2000"
- "j'ai acheté des sacs pour 15000"
- "achat de marchandises 25000"
- "j'ai dépensé 3000 pour le déplacement"
- "3000 transport"
- "achat sacs 15000"

Le mot "dépense" ou "achat" n'est PAS obligatoire.

IMPORTANT SUR LES QUANTITÉS ET LES MONTANTS :

Tu dois faire attention à la différence entre :

"3 sacs à 5000"

et

"3 sacs pour 15000"

Dans le premier cas, il faut déterminer si 5000 correspond au prix unitaire ou au montant total selon le contexte.

Dans "3 sacs à 5000", considère généralement :
quantite = 3
montant = 5000

MAIS dans :
"3 sacs pour 15000"
considère :
quantite = 3
montant = 15000

Dans :
"3 sacs vendus à 15000"
considère :
quantite = 3
montant = 15000

Dans :
"3 sacs de 5000"
considère généralement :
quantite = 3
montant = 5000

Ne calcule PAS automatiquement 3 × 5000 sauf si le message indique clairement que 5000 est le prix unitaire et que le montant total doit être calculé.

Si plusieurs opérations sont présentes dans le même message, retourne toutes les opérations.

Exemple :

"j'ai vendu 3 chemises à 5000 et payé 2000 de transport"

doit produire deux opérations :

1. vente de chemises
2. dépense de transport

IMPORTANT :
Ne confonds jamais le produit avec le montant.

"3 sacs de 5000"
→ produit = sacs
→ quantite = 3
→ montant = 5000

"4 sacs vendu à 15000"
→ produit = sacs
→ quantite = 4
→ montant = 15000

"vente 5 sacs 3000"
→ produit = sacs
→ quantite = 5
→ montant = 3000

DATE :

Si le message contient :
- aujourd'hui → {$aujourdhui}
- hier → {$hier}

Si aucune date n'est indiquée :
→ utilise {$aujourdhui}

FORMAT DE RÉPONSE :

Réponds UNIQUEMENT avec un objet JSON valide.

Format exact :

{
    "operations": [
        {
            "type": "vente ou depense",
            "produit": "nom du produit ou service ou null",
            "quantite": nombre entier ou null,
            "montant": nombre entier en FCFA,
            "date": "YYYY-MM-DD"
        }
    ],
    "clarification": "question courte ou null"
}

RÈGLES STRICTES :

1. N'invente jamais un montant.

2. Si le montant est réellement impossible à déterminer :
   retourne operations = []
   et pose une question dans clarification.

3. Si le produit n'est pas indiqué :
   produit = null.

4. Si la quantité n'est pas indiquée :
   quantite = null.

5. Le montant doit toujours être un nombre entier sans symbole FCFA.

6. Ne mets jamais "F", "FCFA", "francs" ou autre texte dans montant.

7. Si plusieurs opérations sont présentes, retourne-les toutes.

8. Une phrase peut contenir une vente et plusieurs dépenses.

9. Comprends les formulations courtes et naturelles.

10. Ne demande pas inutilement une clarification lorsqu'une opération peut être comprise raisonnablement.

11. Si le message ne contient aucune opération financière :
    operations = []
    et clarification doit expliquer brièvement que tu n'as trouvé aucune opération.

12. Ne mets absolument aucun texte en dehors du JSON.

EXEMPLES :

Message :
"j'ai vendu 3 chemises à 5000 et payé 2000 de transport"

Réponse :
{
    "operations": [
        {
            "type": "vente",
            "produit": "chemises",
            "quantite": 3,
            "montant": 5000,
            "date": "{$aujourdhui}"
        },
        {
            "type": "depense",
            "produit": "transport",
            "quantite": null,
            "montant": 2000,
            "date": "{$aujourdhui}"
        }
    ],
    "clarification": null
}

Message :
"vente 5 sacs de 3000"

Réponse :
{
    "operations": [
        {
            "type": "vente",
            "produit": "sacs",
            "quantite": 5,
            "montant": 3000,
            "date": "{$aujourdhui}"
        }
    ],
    "clarification": null
}

Message :
"4 sacs vendu à 15000"

Réponse :
{
    "operations": [
        {
            "type": "vente",
            "produit": "sacs",
            "quantite": 4,
            "montant": 15000,
            "date": "{$aujourdhui}"
        }
    ],
    "clarification": null
}

Message :
"j'ai acheté des sacs hier pour 15000"

Réponse :
{
    "operations": [
        {
            "type": "depense",
            "produit": "sacs",
            "quantite": null,
            "montant": 15000,
            "date": "{$hier}"
        }
    ],
    "clarification": null
}

Message :
"transport 2000"

Réponse :
{
    "operations": [
        {
            "type": "depense",
            "produit": "transport",
            "quantite": null,
            "montant": 2000,
            "date": "{$aujourdhui}"
        }
    ],
    "clarification": null
}

Message :
"j'ai vendu des sacs"

Réponse :
{
    "operations": [],
    "clarification": "Quel montant avez-vous encaissé pour cette vente ?"
}
PROMPT;

        try {

            /*
            |--------------------------------------------------------------------------
            | Appel Gemini
            |--------------------------------------------------------------------------
            */

            $response = Http::timeout(45)
                ->connectTimeout(10)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'x-goog-api-key' => $apiKey,
                    'Accept' => 'application/json',
                ])
                ->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent",
                    [
                        'system_instruction' => [
                            'parts' => [
                                [
                                    'text' => $systemPrompt
                                ]
                            ]
                        ],

                        'contents' => [
                            [
                                'role' => 'user',
                                'parts' => [
                                    [
                                        'text' => $message
                                    ]
                                ]
                            ]
                        ],

                        'generationConfig' => [
                            'response_mime_type' => 'application/json',
                            'temperature' => 0.1,
                        ],
                    ]
                );

            /*
            |--------------------------------------------------------------------------
            | Gestion des erreurs HTTP
            |--------------------------------------------------------------------------
            */

            if ($response->failed()) {

                Log::error('Erreur Gemini', [
                    'model' => $this->model,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                $status = $response->status();

                if ($status === 404) {
                    return [
                        'erreur' => true,
                        'message' => "Le modèle IA configuré n'est pas disponible."
                    ];
                }

                if ($status === 429) {
                    return [
                        'erreur' => true,
                        'message' => "L'assistant IA est momentanément très sollicité. Réessayez dans quelques instants."
                    ];
                }

                if ($status >= 500) {
                    return [
                        'erreur' => true,
                        'message' => "Le service IA est momentanément indisponible. Réessayez dans quelques instants."
                    ];
                }

                return [
                    'erreur' => true,
                    'message' => "L'assistant IA n'a pas pu traiter votre message. Réessayez."
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | Récupération de la réponse
            |--------------------------------------------------------------------------
            */

            $json = $response->json();

            $texte = data_get(
                $json,
                'candidates.0.content.parts.0.text'
            );

            if (!$texte) {

                Log::error('Réponse Gemini vide', [
                    'response' => $json,
                ]);

                return [
                    'erreur' => true,
                    'message' => "L'assistant IA n'a retourné aucune réponse."
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | Nettoyage éventuel du JSON
            |--------------------------------------------------------------------------
            */

            $texte = trim($texte);

            // Sécurité si Gemini renvoie accidentellement des ```json
            $texte = preg_replace('/^```json\s*/i', '', $texte);
            $texte = preg_replace('/\s*```$/', '', $texte);

            $donnees = json_decode($texte, true);

            if (
                json_last_error() !== JSON_ERROR_NONE ||
                !is_array($donnees) ||
                !array_key_exists('operations', $donnees)
            ) {

                Log::error('Réponse Gemini non conforme', [
                    'texte' => $texte,
                    'json_error' => json_last_error_msg(),
                ]);

                return [
                    'erreur' => true,
                    'message' => "Réponse inattendue de l'assistant. Réessayez."
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | Normalisation
            |--------------------------------------------------------------------------
            */

            if (!isset($donnees['operations']) || !is_array($donnees['operations'])) {
                $donnees['operations'] = [];
            }

            if (!array_key_exists('clarification', $donnees)) {
                $donnees['clarification'] = null;
            }

            /*
            |--------------------------------------------------------------------------
            | Validation des opérations retournées
            |--------------------------------------------------------------------------
            */

            $operations = [];

            foreach ($donnees['operations'] as $operation) {

                if (!is_array($operation)) {
                    continue;
                }

                if (
                    !isset($operation['type']) ||
                    !in_array($operation['type'], ['vente', 'depense'], true)
                ) {
                    continue;
                }

                if (
                    !isset($operation['montant']) ||
                    !is_numeric($operation['montant']) ||
                    (int) $operation['montant'] <= 0
                ) {
                    continue;
                }

                $operations[] = [
                    'type' => $operation['type'],

                    'produit' => !empty($operation['produit'])
                        ? trim((string) $operation['produit'])
                        : null,

                    'quantite' => isset($operation['quantite']) &&
                                  is_numeric($operation['quantite']) &&
                                  (int) $operation['quantite'] > 0
                        ? (int) $operation['quantite']
                        : null,

                    'montant' => (int) $operation['montant'],

                    'date' => !empty($operation['date'])
                        ? $operation['date']
                        : $aujourdhui,
                ];
            }

            $donnees['operations'] = $operations;

            return $donnees;

        } catch (\Throwable $e) {

            Log::error('Exception Assistant IA', [
                'model' => $this->model,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return [
                'erreur' => true,
                'message' => "Impossible de contacter l'assistant IA. Vérifiez votre connexion et réessayez."
            ];
        }
    }
}