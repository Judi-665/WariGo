<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifierAbonnement
{
    /**
     * Vérifie que l'utilisateur possède encore
     * un essai ou un abonnement actif.
     *
     * Ce middleware doit être utilisé uniquement
     * sur les routes nécessitant un accès complet.
     *
     * Le dashboard et la page abonnement restent accessibles.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        /*
         * Sécurité supplémentaire :
         * si aucun utilisateur n'est connecté.
         */
        if (!$user) {
            return redirect()->route('login');
        }

        /*
         * L'utilisateur n'a plus d'accès actif.
         */
        if (!$user->aAccesActif()) {
            return redirect()
                ->route('abonnement.index')
                ->with(
                    'status',
                    'Votre essai gratuit ou votre abonnement a expiré. Choisissez une offre pour continuer.'
                );
        }

        /*
         * Accès autorisé.
         */
        return $next($request);
    }
}