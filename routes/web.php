<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotesController;
use App\Http\Controllers\ComptabiliteController;
use App\Http\Controllers\MatieresController;


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Pages protégées
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Notes de l'élève
    Route::get('/notes', [NotesController::class, 'index'])->name('notes.index');

    // Statut comptabilité
    Route::get('/comptabilite', [ComptabiliteController::class, 'index'])->name('compta.index');

    // Matières & fichiers
    Route::get('/matieres', [MatieresController::class, 'index'])->name('matieres.index');
    Route::post('/matieres/{matiere}/fichiers', [MatieresController::class, 'storeFichier'])
        ->name('matieres.fichiers.store');
});
