<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\CertificatController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\AnnonceEmploiController;
use App\Http\Controllers\AdministrateurController;

// page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// routes CRUD etudiants
Route::get('/etudiants/create', [EtudiantController::class, 'create'])->name('etudiants_create');
Route::post('/etudiants', [EtudiantController::class, 'store'])->name('etudiants.store');
Route::get('/etudiants/{id}', [EtudiantController::class, 'show'])->name('etudiants_show');
Route::get('/etudiants/{id}/edit', [EtudiantController::class, 'edit'])->name('etudiants_edit');
Route::put('/etudiants/{id}', [EtudiantController::class, 'update'])->name('etudiants_update');
Route::delete('/etudiants/{id}', [EtudiantController::class, 'destroy'])->name('etudiants_destroy');

// routes CRUD certificats
Route::get('/certificats/create', [CertificatController::class, 'create'])->name('certificats_create');
Route::post('/certificats', [CertificatController::class, 'store'])->name('certificats.store');
Route::get('/certificats/{id}', [CertificatController::class, 'show'])->name('certificats.show');
Route::get('/certificats/{id}/edit', [CertificatController::class, 'edit'])->name('certificats.edit');
Route::put('/certificats/{id}', [CertificatController::class, 'update'])->name('certificats.update');
Route::delete('/certificats/{id}', [CertificatController::class, 'destroy'])->name('certificats.destroy');

// routes CRUD administrateurs
Route::get('/administrateurs/create', [AdministrateurController::class, 'create'])->name('administrateurs_create');
Route::post('/administrateurs', [AdministrateurController::class, 'store'])->name('administrateurs.store');
Route::get('/administrateurs/{id}', [AdministrateurController::class, 'show'])->name('administrateurs.show');
Route::get('/administrateurs/{id}/edit', [AdministrateurController::class, 'edit'])->name('administrateurs.edit');
Route::put('/administrateurs/{id}', [AdministrateurController::class, 'update'])->name('administrateurs.update');
Route::delete('/administrateurs/{id}', [AdministrateurController::class, 'destroy'])->name('administrateurs.destroy');

// routes CRUD annonces d'emploi
Route::get('/annonces/create', [AnnonceEmploiController::class, 'create'])->name('annonces_create');
Route::post('/annonces', [AnnonceEmploiController::class, 'store'])->name('annonces.store');
Route::get('/annonces/{id}', [AnnonceEmploiController::class, 'show'])->name('annonces.show');
Route::get('/annonces/{id}/edit', [AnnonceEmploiController::class, 'edit'])->name('annonces.edit');
Route::put('/annonces/{id}', [AnnonceEmploiController::class, 'update'])->name('annonces.update');
Route::delete('/annonces/{id}', [AnnonceEmploiController::class, 'destroy'])->name('annonces.destroy');

// routes CRUD professeurs
Route::get('/professeurs/create', [ProfesseurController::class, 'create'])->name('professeurs_create');
Route::post('/professeurs', [ProfesseurController::class, 'store'])->name('professeurs.store');
Route::get('/professeurs/{id}', [ProfesseurController::class, 'show'])->name('professeurs.show');
Route::get('/professeurs/{id}/edit', [ProfesseurController::class, 'edit'])->name('professeurs.edit');
Route::put('/professeurs/{id}', [ProfesseurController::class, 'update'])->name('professeurs.update');
Route::delete('/professeurs/{id}', [ProfesseurController::class, 'destroy'])->name('professeurs.destroy');

// routes CRUD cours
Route::get('/cours/create', [CoursController::class, 'create'])->name('cours_create');
Route::post('/cours', [CoursController::class, 'store'])->name('cours.store');
Route::get('/cours/{id}', [CoursController::class, 'show'])->name('cours_show');
Route::get('/cours/{id}/edit', [CoursController::class, 'edit'])->name('cours.edit');
Route::put('/cours/{id}', [CoursController::class, 'update'])->name('cours.update');
Route::delete('/cours/{id}', [CoursController::class, 'destroy'])->name('cours.destroy');

// routes CRUD portfolios
Route::get('/portfolios/create', [PortfolioController::class, 'create'])->name('portfolios_create');
Route::post('/portfolios', [PortfolioController::class, 'store'])->name('portfolios.store');
Route::get('/portfolios/{id}', [PortfolioController::class, 'show'])->name('portfolios.show');
Route::get('/portfolios/{id}/edit', [PortfolioController::class, 'edit'])->name('portfolios.edit');
Route::put('/portfolios/{id}', [PortfolioController::class, 'update'])->name('portfolios.update');
Route::delete('/portfolios/{id}', [PortfolioController::class, 'destroy'])->name('portfolios.destroy');

// dashboard principal : affiche tous les tableaux
Route::get('/lists', [ListController::class, 'lists_index'])->name('lists_index');

// authentification (login, register, etc.)
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
