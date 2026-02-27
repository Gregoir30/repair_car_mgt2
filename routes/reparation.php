<?php

use App\Http\Controllers\ReparationController;
use Illuminate\Support\Facades\Route;

// Routes CRUD pour les réparations
Route::prefix('reparations')->name('reparations.')->group(function () {
    // Liste avec recherche
    Route::get('/', [ReparationController::class, 'index'])->name('index');
    
    // Formulaire de création
    Route::get('/create', [ReparationController::class, 'create'])->name('create');
    
    // Enregistrement
    Route::post('/', [ReparationController::class, 'store'])->name('store');
    
    // Détails
    Route::get('/{reparation}', [ReparationController::class, 'show'])->name('show');
    
    // Formulaire d'édition
    Route::get('/{reparation}/edit', [ReparationController::class, 'edit'])->name('edit');
    
    // Mise à jour
    Route::put('/{reparation}', [ReparationController::class, 'update'])->name('update');
    
    // Suppression
    Route::delete('/{reparation}', [ReparationController::class, 'destroy'])->name('destroy');
    
    // Routes supplémentaires
    Route::post('/{reparation}/changer-statut', [ReparationController::class, 'changerStatut'])->name('changer-statut');
    Route::get('/export', [ReparationController::class, 'export'])->name('export');
    Route::get('/recherche/rapide', [ReparationController::class, 'rechercheRapide'])->name('recherche.rapide');
    Route::get('/statistiques', [ReparationController::class, 'statistiques'])->name('statistiques');
});