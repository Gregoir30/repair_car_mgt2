<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\{
    HomeController,
    AdminController,
    UserController,
    TechnicienController,
    PieceController,
    ClientController,
    VehiculeController,
    CompetenceController,
};

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'welcome'])->name('welcome');

Route::get('/home', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Authentification
|--------------------------------------------------------------------------
*/

Auth::routes();



Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [HomeController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/profile', [HomeController::class, 'profile'])
        ->name('profile');

    // Ressources accessibles aux users
    Route::resource('techniciens', TechnicienController::class);
    Route::resource('pieces', PieceController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('vehicules', VehiculeController::class);
    Route::resource('competences', CompetenceController::class);
    Route::resource('users', UserController::class); // Changed from 'user' to 'users'

    // Ajustement du stock
    Route::get('pieces/{piece}/adjust-stock', [PieceController::class, 'adjustStock'])
        ->name('pieces.adjust-stock');

    Route::post('pieces/{piece}/adjust-stock', [PieceController::class, 'adjustStockPost'])
        ->name('pieces.adjust-stock.post');

    
});

// Routes Admin


Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    Route::resource('users', UserController::class)->except(['show']);
});

// Modules séparés

require __DIR__.'/reparation.php';