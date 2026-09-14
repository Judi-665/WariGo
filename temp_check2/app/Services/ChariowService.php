<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChariowService
{
    public function validerLicence(string $licenceKey): array
{
    $apiKey = config('services.chariow.key');

    $response = Http::withHeaders([
        'Authorization' => "Bearer {$apiKey}",
    ])->get("https://api.chariow.com/v1/licenses/" . urlencode($licenceKey));

    if ($response->failed()) {
        return ['valide' => false, 'message' => "Code d'activation invalide."];
    }

    $data = $response->json('data');

    if (!($data['is_active'] ?? false)) {
        return ['valide' => false, 'message' => "Cette licence n'est pas active."];
    }

    $productId = $data['product_id'] ?? null;
    $produits = config('services.chariow.produits');

    if (!$productId || !array_key_exists($productId, $produits)) {
        return ['valide' => false, 'message' => "Ce produit n'est pas reconnu par Wari. Contacte le support."];
    }

    return ['valide' => true, ...$produits[$productId]];
}
}