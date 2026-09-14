<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifierAbonnement
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()->aAccesActif()) {
            return redirect()->route('abonnement.index')
                ->with('status', 'Ton essai gratuit ou ton abonnement a expiré. Choisis une offre pour continuer.');
        }

        return $next($request);
    }
}