<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EstAbonne
{
    /**
     * Handle an incoming request.
     * Vérifie que l'utilisateur est authentifié et a un abonnement actif.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est authentifié 
        if (!$request->user()) {
            return redirect('/login');
        }

        // Vérifier si l'utilisateur authentifié a un abonnement actif
        if (!$request->user()->est_abonne()) {
            return redirect('/login')->with('error', 'Vous devez avoir un abonnement actif pour accéder à cette ressource.');
        }

        return $next($request);
    }
}
