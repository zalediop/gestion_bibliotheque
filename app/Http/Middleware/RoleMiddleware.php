<?php
// app/Http/Middleware/RoleMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Vérifie si l'utilisateur a le bon rôle
     *
     * @param  string  $role  Le rôle requis (admin, bibliothecaire)
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Vérifier si l'utilisateur est connecté
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Veuillez vous connecter.');
        }

        // 2. Vérifier si l'utilisateur a le bon rôle
        if (auth()->user()->role !== $role) {
            abort(403, 'Accès interdit. Vous n\'avez pas les permissions nécessaires.');
        }

        // 3. Si tout est OK → continuer vers le controller
        return $next($request);
    }
}