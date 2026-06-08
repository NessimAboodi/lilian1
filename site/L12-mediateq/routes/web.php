<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RechercheController;
use App\Http\Controllers\NouveautesController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\CardController;
use Illuminate\Http\Request;
use App\Http\Controllers\AbonnementController;
use App\Http\Controllers\EmpruntController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('catalogue.index');
});

// routes de recherche et catalogue
Route::get('/catalogue',              [RechercheController::class, 'index'])->name('catalogue.index');
Route::post('/catalogue/recherche',   [RechercheController::class, 'search'])->name('catalogue.recherche');
Route::get('/catalogue/nouveautes',   [NouveautesController::class, 'index'])->name('catalogue.nouveautes');
Route::get('/catalogue/faq',          fn() => view('faq'))->name('catalogue.faq');
Route::get('/catalogue/recherche-avancee', fn() => view('recherche.avancee'))->name('catalogue.rechercheAvancee');

// quand merge voir avec Hugo
// Route::middleware('EstAbonne')->group(function () {

// });
// routes de profil utilisateur (basées sur le scaffolding Laravel Breeze)
Route::middleware('auth')->group(function () {


    // Page "Mes emprunts"
    Route::get('/mes-emprunts', [EmpruntController::class, 'mesEmprunts'])
        ->name('emprunts.mes-emprunts')
        ->middleware('auth');
    Route::post('/emprunts/prolonger', [EmpruntController::class, 'prolonger'])->name('emprunts.prolonger');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // route pour la fonction updateUser dans ProfileController
    // Afficher le formulaire
    Route::get('/abonnements/create', [AbonnementController::class, 'create'])->name('abonnements.create');
    // Traiter la soumission du formulaire
    Route::post('/abonnements', [AbonnementController::class, 'store'])->name('abonnements.store');
    Route::post('/profile/updateUser', [ProfileController::class, 'updateUser'])->name('profile.updateUser');
    Route::get('/become-subscriber', [SubscriberController::class, 'register'])->name('become.subscriber');
    Route::post('/become-subscriber', [SubscriberController::class, 'store'])->name('become.subscriber');
    Route::post('/card/declare-lost', [CardController::class, 'declareLost'])
        ->name('card.declare-lost')
        ->middleware('auth');
    Route::post('/card/declare-found', [CardController::class, 'declareFound'])
        ->name('card.declare-found')
        ->middleware('auth');
});
require __DIR__ . '/auth.php';
