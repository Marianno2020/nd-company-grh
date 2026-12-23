<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\PosteController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Middleware\CompteActif;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/connexion');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [LoginController::class, 'create'])->name('login');
    Route::post('/connexion', [LoginController::class, 'store']);
});

Route::middleware(['auth', CompteActif::class])->group(function () {
    Route::view('/tableau-de-bord', 'dashboard')->name('dashboard');
    Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout');

    Route::middleware('can:employes.voir')->group(function () {
        Route::get('/presences', [PresenceController::class, 'index'])->name('presences.index');
        Route::get('/presences/rapport', [PresenceController::class, 'rapport'])->name('presences.rapport');
        Route::get('/presences/export', [PresenceController::class, 'exporter'])->name('presences.exporter');
    });

    Route::middleware('can:employes.gerer')->group(function () {
        Route::post('/presences', [PresenceController::class, 'store'])->name('presences.store');
        Route::resource('employes', EmployeController::class)->only('create', 'store', 'edit', 'update');
        Route::post('/employes/{employe}/documents', [EmployeController::class, 'ajouterDocument'])->name('employes.documents');
        Route::get('/documents/{document}', [EmployeController::class, 'telecharger'])->name('documents.telecharger');
    });

    Route::middleware('can:employes.voir')->group(function () {
        Route::resource('employes', EmployeController::class)->only('index', 'show');
        Route::get('/employes/{employe}/photo', [EmployeController::class, 'photo'])->name('employes.photo');
    });

    Route::middleware('can:employes.voir')->group(function () {
        Route::get('/departements', [DepartementController::class, 'index'])->name('departements.index');
        Route::get('/postes', [PosteController::class, 'index'])->name('postes.index');
    });

    Route::middleware('can:employes.gerer')->group(function () {
        Route::resource('departements', DepartementController::class)->only('store', 'update', 'destroy');
        Route::resource('postes', PosteController::class)->only('store', 'update', 'destroy');
    });

    Route::middleware('can:utilisateurs.gerer')->group(function () {
        Route::get('/utilisateurs', [UtilisateurController::class, 'index'])->name('utilisateurs.index');
        Route::put('/utilisateurs/{user}', [UtilisateurController::class, 'update'])->name('utilisateurs.update');
    });
});
