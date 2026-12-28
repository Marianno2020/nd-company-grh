<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CongeController;
use App\Http\Controllers\ContratController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\MotDePasseController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\PaieController;
use App\Http\Controllers\PosteController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\RecrutementController;
use App\Http\Controllers\SanctionController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Middleware\CompteActif;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/connexion');
Route::get('/offres-emploi', [RecrutementController::class, 'publiques'])->name('offres.publiques');
Route::get('/offres-emploi/{offre}/postuler', [RecrutementController::class, 'postuler'])->name('offres.postuler');
Route::post('/offres-emploi/{offre}/postuler', [RecrutementController::class, 'recevoir'])->middleware('throttle:5,10')->name('offres.postuler.envoyer');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [LoginController::class, 'create'])->name('login');
    Route::post('/connexion', [LoginController::class, 'store']);
});

Route::middleware(['auth', CompteActif::class])->group(function () {
    Route::get('/tableau-de-bord', DashboardController::class)->name('dashboard');
    Route::get('/mon-mot-de-passe', [MotDePasseController::class, 'edit'])->name('motdepasse.edit');
    Route::put('/mon-mot-de-passe', [MotDePasseController::class, 'update'])->name('motdepasse.update');
    Route::middleware('can:paie.voir')->group(function () {
        Route::get('/paie', [PaieController::class, 'index'])->name('paie.index');
        Route::get('/paie/{bulletin}', [PaieController::class, 'show'])->name('paie.bulletin');
    });
    Route::post('/paie', [PaieController::class, 'generer'])->middleware('can:paie.gerer')->name('paie.generer');

    Route::get('/contrats', [ContratController::class, 'index'])->middleware('can:employes.voir')->name('contrats.index');
    Route::middleware('can:employes.gerer')->group(function () {
        Route::resource('contrats', ContratController::class)->only('create', 'store', 'edit', 'update');
        Route::post('/contrats/{contrat}/archiver', [ContratController::class, 'archiver'])->name('contrats.archiver');
        Route::get('/contrats/{contrat}/fichier', [ContratController::class, 'fichier'])->name('contrats.fichier');
    });

    Route::get('/rapports', [RapportController::class, 'index'])->middleware('can:rapports.voir')->name('rapports.index');
    Route::middleware('can:employes.gerer')->group(function () {
        Route::post('/recrutement', [RecrutementController::class, 'store'])->name('offres.store');
        Route::post('/recrutement/{offre}/publier', [RecrutementController::class, 'publier'])->name('offres.publier');
        Route::post('/recrutement/{offre}/candidats', [RecrutementController::class, 'ajouterCandidat'])->name('candidats.store');
        Route::put('/candidats/{candidat}', [RecrutementController::class, 'evaluer'])->name('candidats.evaluer');
        Route::get('/candidats/{candidat}/cv', [RecrutementController::class, 'cv'])->name('candidats.cv');
    });
    Route::middleware('can:employes.voir')->group(function () {
        Route::get('/recrutement', [RecrutementController::class, 'index'])->name('offres.index');
        Route::get('/recrutement/{offre}', [RecrutementController::class, 'show'])->name('offres.show');
    });

    Route::middleware('can:employes.gerer')->group(function () {
        Route::post('/formations', [FormationController::class, 'store'])->name('formations.store');
        Route::post('/formations/{formation}/sessions', [FormationController::class, 'planifier'])->name('formations.planifier');
        Route::post('/sessions/{session}/inscriptions', [FormationController::class, 'inscrire'])->name('formations.inscrire');
        Route::put('/participations/{participation}', [FormationController::class, 'suivre'])->name('participations.suivre');
        Route::delete('/participations/{participation}', [FormationController::class, 'desinscrire'])->name('participations.desinscrire');
    });
    Route::middleware('can:employes.voir')->group(function () {
        Route::get('/formations', [FormationController::class, 'index'])->name('formations.index');
        Route::get('/sessions/{session}', [FormationController::class, 'show'])->name('formations.session');
    });

    Route::get('/evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::post('/evaluations', [EvaluationController::class, 'store'])->name('evaluations.store');
    Route::middleware('can:employes.gerer')->group(function () {
        Route::get('/sanctions', [SanctionController::class, 'index'])->name('sanctions.index');
        Route::post('/sanctions', [SanctionController::class, 'store'])->name('sanctions.store');
        Route::get('/sanctions/{sanction}/justificatif', [SanctionController::class, 'justificatif'])->name('sanctions.justificatif');
    });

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

    Route::middleware('can:conges.demander')->group(function () {
        Route::get('/conges', [CongeController::class, 'index'])->name('conges.index');
        Route::post('/conges', [CongeController::class, 'store'])->name('conges.store');
        Route::post('/conges/{demande}/annuler', [CongeController::class, 'annuler'])->name('conges.annuler');
    });
    Route::get('/conges-a-valider', [CongeController::class, 'validation'])->name('conges.validation');
    Route::post('/conges/{demande}/decision', [CongeController::class, 'decider'])->name('conges.decider');

    Route::middleware('can:utilisateurs.gerer')->group(function () {
        Route::post('/employes/{employe}/compte', [CongeController::class, 'creerCompte'])->name('employes.compte');
        Route::get('/utilisateurs', [UtilisateurController::class, 'index'])->name('utilisateurs.index');
        Route::put('/utilisateurs/{user}', [UtilisateurController::class, 'update'])->name('utilisateurs.update');
        Route::post('/utilisateurs/{user}/mot-de-passe', [UtilisateurController::class, 'reinitialiser'])->name('utilisateurs.motdepasse');
    });
});
