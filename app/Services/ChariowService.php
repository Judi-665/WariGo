<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChariowService
{
    /**
     * Vérifie une licence Chariow et retourne les informations
     * nécessaires à WariGo.
     */
    public function validerLicence(string $licenceKey): array
    {
        $licenceKey = trim($licenceKey);
        $apiKey = config('services.chariow.key');

        /*
         * Vérification des paramètres.
         */
        if (empty($licenceKey)) {
            return [
                'valide' => false,
                'message' => 'Veuillez saisir une clé de licence.',
            ];
        }

        if (empty($apiKey)) {
            Log::error('Chariow API key missing');

            return [
                'valide' => false,
                'message' => 'La configuration Chariow est incomplète.',
            ];
        }

        /*
         * Appel à l'API Chariow.
         *
         * IMPORTANT :
         * On utilise la clé de licence reçue par le client.
         */
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Accept' => 'application/json',
            ])
                ->timeout(15)
                ->get(
                    'https://api.chariow.com/v1/licenses/' .
                    urlencode($licenceKey)
                );
        } catch (\Throwable $e) {

            Log::error('Chariow API connection error', [
                'message' => $e->getMessage(),
            ]);

            return [
                'valide' => false,
                'message' => 'Impossible de contacter le serveur Chariow. Veuillez réessayer.',
            ];
        }

        /*
         * Gestion des erreurs HTTP.
         */
        if ($response->failed()) {

            $status = $response->status();
            $message = $response->json('message');

            Log::warning('Chariow license validation failed', [
                'status' => $status,
                'message' => $message,
                'license_suffix' => substr($licenceKey, -4),
            ]);

            if ($status === 404) {
                return [
                    'valide' => false,
                    'message' => 'Cette clé de licence est introuvable.',
                ];
            }

            if ($status === 401 || $status === 403) {
                Log::error('Chariow authentication error', [
                    'status' => $status,
                ]);

                return [
                    'valide' => false,
                    'message' => 'Erreur de connexion avec Chariow.',
                ];
            }

            return [
                'valide' => false,
                'message' => $message
                    ?? 'Impossible de vérifier cette licence.',
            ];
        }

        /*
         * Récupération de la réponse JSON.
         */
        $payload = $response->json();

        $data = $payload['data'] ?? null;

        if (!is_array($data)) {

            Log::error('Invalid Chariow license response', [
                'response' => $payload,
            ]);

            return [
                'valide' => false,
                'message' => 'La réponse de Chariow est invalide.',
            ];
        }

        /*
         * ---------------------------------------------------------
         * INFORMATIONS DE LA LICENCE
         * ---------------------------------------------------------
         */

        $status = $data['status'] ?? null;

        $isActive = (bool) ($data['is_active'] ?? false);

        $isExpired = (bool) ($data['is_expired'] ?? false);

        $isRevoked = !empty($data['revoked_at']);

        /*
         * ---------------------------------------------------------
         * VÉRIFICATION DU STATUT
         * ---------------------------------------------------------
         */

        if (!$isActive) {

            if ($isRevoked) {
                return [
                    'valide' => false,
                    'message' => 'Cette licence a été révoquée.',
                ];
            }

            if ($isExpired) {
                return [
                    'valide' => false,
                    'message' => 'Cette licence a expiré.',
                ];
            }

            return [
                'valide' => false,
                'message' => 'Cette licence n’est pas active.',
            ];
        }

        /*
         * ---------------------------------------------------------
         * VÉRIFICATION DE L'EXPIRATION
         * ---------------------------------------------------------
         */

        if ($isExpired) {
            return [
                'valide' => false,
                'message' => 'Cette licence a expiré.',
            ];
        }

        /*
         * ---------------------------------------------------------
         * INFORMATIONS DU PRODUIT
         * ---------------------------------------------------------
         */

        $product = $data['product'] ?? null;

        if (!is_array($product)) {

            Log::error('Chariow product information missing', [
                'license_id' => $data['id'] ?? null,
            ]);

            return [
                'valide' => false,
                'message' => 'Le produit associé à cette licence est introuvable.',
            ];
        }

        /*
         * Chariow retourne :
         *
         * product.id
         * product.name
         * product.type
         */
        $productId = $product['id'] ?? null;
        $productName = $product['name'] ?? null;

        if (empty($productId)) {
            return [
                'valide' => false,
                'message' => 'L’identifiant du produit est manquant.',
            ];
        }

        /*
         * ---------------------------------------------------------
         * PRODUITS AUTORISÉS
         * ---------------------------------------------------------
         *
         * Dans config/services.php :
         *
         * 'chariow' => [
         *     'key' => env('CHARIOW_KEY'),
         *
         *     'produits' => [
         *         'prd_b5efsx4d' => [
         *             'nom' => 'Abonnement Wari — Hebdomadaire',
         *             'duree' => 'weekly',
         *         ],
         *     ],
         * ],
         */

        $produits = config('services.chariow.produits', []);

        if (!is_array($produits)) {
            $produits = [];
        }

        /*
         * Si aucun produit n'est configuré, on bloque l'accès.
         * Cela évite qu'une licence Chariow d'un autre produit
         * puisse être utilisée sur WariGo.
         */
        if (!array_key_exists($productId, $produits)) {

            Log::warning('Unauthorized Chariow product', [
                'product_id' => $productId,
                'product_name' => $productName,
                'license_suffix' => substr($licenceKey, -4),
            ]);

            return [
                'valide' => false,
                'message' => 'Cette licence appartient à un produit non autorisé.',
            ];
        }

        /*
         * ---------------------------------------------------------
         * ACTIVATIONS
         * ---------------------------------------------------------
         */

        $activations = $data['activations'] ?? [];

        $activationCount = (int) ($activations['count'] ?? 0);
        $maxActivations = (int) ($activations['max'] ?? 0);
        $remainingActivations = (int) ($activations['remaining'] ?? 0);

        /*
         * IMPORTANT :
         *
         * On ne tente PAS automatiquement /activate ici.
         *
         * Une licence active peut déjà avoir :
         *
         * count = 1
         * max = 1
         * remaining = 0
         *
         * C'est exactement le cas de ta licence de test.
         *
         * La vérification d'une licence active ne doit pas
         * consommer une nouvelle activation.
         */

        /*
         * ---------------------------------------------------------
         * DONNÉES CLIENT
         * ---------------------------------------------------------
         */

        $customer = $data['customer'] ?? [];

        $customerId = $customer['id'] ?? null;
        $customerName = $customer['name'] ?? null;
        $customerEmail = $customer['email'] ?? null;

        /*
         * ---------------------------------------------------------
         * DATE D'EXPIRATION
         * ---------------------------------------------------------
         */

        $expiresAt = $data['expires_at'] ?? null;

        /*
         * ---------------------------------------------------------
         * INFORMATIONS DE LICENCE
         * ---------------------------------------------------------
         */

        $licenseId = $data['id'] ?? null;

        /*
         * ---------------------------------------------------------
         * LICENCE VALIDE
         * ---------------------------------------------------------
         */

        return [
            'valide' => true,

            /*
             * Informations du produit configurées dans Laravel.
             */
            ...$produits[$productId],

            /*
             * Informations Chariow.
             */
            'licence' => [
                'id' => $licenseId,
                'key' => $licenceKey,
                'status' => $status,
                'active' => $isActive,
                'expired' => $isExpired,
                'expires_at' => $expiresAt,
            ],

            'produit' => [
                'id' => $productId,
                'nom' => $productName,
            ],

            'activations' => [
                'count' => $activationCount,
                'max' => $maxActivations,
                'remaining' => $remainingActivations,
            ],

            'client' => [
                'id' => $customerId,
                'nom' => $customerName,
                'email' => $customerEmail,
            ],
        ];
    }
}