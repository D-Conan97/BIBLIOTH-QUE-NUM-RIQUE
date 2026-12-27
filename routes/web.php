<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BibliothequeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureGenresSelected;
use App\Http\Controllers\RecommandationController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('register');
    }

    return redirect()->route('dashboard');
});

// Authentification
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');



// Espace connecté (profil, préférences, bibliothèque, dépôt, recommandations)
Route::middleware(['auth', EnsureGenresSelected::class])->group(function ()  {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Préférences / genres (onboarding)
    Route::get('/choisir-genre', [PreferenceController::class, 'showGenres'])->name('preferences.genres');
    Route::post('/choisir-genre', [PreferenceController::class, 'saveGenres'])->name('preferences.genres.save');
    // Catalogue public (lecture)
    Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');
    // Gestion des livres (routes statiques avant /{id})
    Route::get('/livres/create', [LivreController::class, 'create'])->name('livres.create');
    Route::post('/livres', [LivreController::class, 'store'])->name('livres.store');
    Route::get('/livres/{id}/edit', [LivreController::class, 'edit'])->name('livres.edit');
    Route::put('/livres/{id}', [LivreController::class, 'update'])->name('livres.update');
    Route::delete('/livres/{id}', [LivreController::class, 'destroy'])->name('livres.destroy');
    Route::delete('/livres/{id}/depot', [LivreController::class, 'destroyDepot'])->name('livres.depot.destroy');

    // Bibliothèque personnelle & interactions
    Route::get('/ma-bibliotheque', [BibliothequeController::class, 'index'])->name('bibliotheque.index');
    Route::delete('/ma-bibliotheque/lecture/{id}', [BibliothequeController::class, 'removeLecture'])->name('bibliotheque.lecture.destroy');
     Route::delete('/ma-bibliotheque/favoris/{id}', [BibliothequeController::class, 'removeFavori'])->name('bibliotheque.favori.destroy');
    Route::post('/livres/{id}/favori', [BibliothequeController::class, 'toggleFavori'])->name('livres.favori');
    Route::post('/livres/{id}/lecture', [BibliothequeController::class, 'setStatutLecture'])->name('livres.lecture');
    Route::post('/livres/{id}/telecharger', [BibliothequeController::class, 'telecharger'])->name('livres.telecharger');
 
    // Recommandations
    Route::get('/recommandations', [RecommandationController::class, 'index'])->name('recommandations.index');
});

// Modération (réservée aux administrateurs authentifiés)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/moderation', [ModerationController::class, 'index'])->name('moderation.index');
    Route::get('/moderation/{id}', [ModerationController::class, 'show'])->name('moderation.show');
    Route::get('/moderation/livres/{id}/pdf', [ModerationController::class, 'voirPdf'])->name('moderation.pdf');
    Route::post('/moderation/{id}/accepter', [ModerationController::class, 'accepter'])->name('moderation.accepter');
    Route::post('/moderation/{id}/refuser', [ModerationController::class, 'refuser'])->name('moderation.refuser');
});

// Détail d'un livre (placé après /livres/create)
Route::get('/livres/{id}', [LivreController::class, 'show'])->name('livres.show');