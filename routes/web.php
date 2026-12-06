<?php

use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\BrowseController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// public routes
Route::get('/', [BrowseController::class, 'index'])->name('home');
Route::get('/movies/{movie}', [FavoriteController::class, 'show'])->name('movies.show');

// OWASP A01: Broken Access Control -> Routes afgeschermd met 'auth' middleware.
// Alleen ingelogde gebruikers kunnen bij hun favorieten of accountgegevens.
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/library', [FavoriteController::class, 'index'])->name('library.index');
    Route::post('/movies/{movie}/favorite', [FavoriteController::class, 'toggle'])->name('movies.favorite');
});

// OWASP A01: Role-Based Access Control (RBAC).
// Controleert via is_admin boolean of de ingelogde gebruiker admin-rechten heeft.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
    Route::get('/movies/create', [MovieController::class, 'create'])->name('movies.create');
    Route::post('/movies', [MovieController::class, 'store'])->name('movies.store');

    Route::get('/tmdb/search', [MovieController::class, 'searchTmdb'])->name('tmdb.search');

    Route::get('/movies/{movie}/edit', [MovieController::class, 'edit'])->name('movies.edit');
    Route::put('/movies/{movie}', [MovieController::class, 'update'])->name('movies.update');
    Route::post('/movies/{movie}/status', [MovieController::class, 'toggleStatus'])->name('movies.toggle-status');
    Route::delete('/movies/{movie}', [MovieController::class, 'destroy'])->name('movies.destroy');
});


require __DIR__ . '/auth.php';