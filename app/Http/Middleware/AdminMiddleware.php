<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté.');
        }

        // Vérifier si l'utilisateur a le rôle admin
        $user = Auth::user();
        
        // Méthode 1: Si vous avez une colonne 'role' dans votre table users
        if ($user->role !== 'admin') {
            // abort(403, 'Accès non autorisé.');
            return redirect()->route('dashboard')->with('error', 'Accès réservé aux administrateurs.');
        }

        // Méthode 2: Si vous utilisez Spatie Laravel Permission
        // if (!$user->hasRole('admin')) {
        //     return redirect()->route('dashboard')->with('error', 'Accès réservé aux administrateurs.');
        // }

        // Méthode 3: Si vous avez plusieurs rôles admin
        // $allowedRoles = ['admin', 'super-admin', 'manager'];
        // if (!in_array($user->role, $allowedRoles)) {
        //     return redirect()->route('dashboard')->with('error', 'Accès non autorisé.');
        // }

        return $next($request);
    }
}