<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Contracts\Auth\Authenticatable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 
                Schema::defaultStringLength(191);
        // Directive Blade pour vérifier si l'utilisateur est admin
        Blade::if('admin', function () {
            return Auth::check() && Auth::user()->role === 'admin';
        });
        
        // Pour plusieurs rôles
        Blade::if('hasRole', function ($role) {
            if (!Auth::check()) return false;
            
            $user = Auth::user();
            $userRole = $user->role ?? null;
            
            if (is_array($role)) {
                return in_array($userRole, $role);
            }
            
            return $userRole === $role;
        });
        
        // Directive pour vérifier si l'utilisateur est authentifié
        Blade::if('authenticated', function () {
            return Auth::check();
        });
        
        // Directive pour vérifier si l'utilisateur est invité (non authentifié)
        Blade::if('guest', function () {
            return !Auth::check();
        });
    }
}