<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Services\TmdbService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FavoriteController extends Controller
{
    /**
     * Toont de favorietenpagina (/library) van de ingelogde gebruiker.
     */
    public function index(): View
    {
        // Haal alleen de favoriete films op van de momenteel ingelogde gebruiker
        $movies = auth()->user()->favoriteMovies()->where('is_active', true)->latest()->get();

        return view('library', compact('movies'));
    }

    public function show(Movie $movie, TmdbService $tmdbService): View
    {
        abort_unless($movie->is_active, 404);

        $user = auth()->user();
        $showTrailer = $user !== null && $user->favoriteMovies()->count() >= 4;
        $trailerKey = $showTrailer ? $tmdbService->trailerKey($movie->tmdb_id) : null;
        $isFavorited = $user?->favoriteMovies()->whereKey($movie->id)->exists() ?? false;

        return view('movies.show', compact('movie', 'showTrailer', 'trailerKey', 'isFavorited'));
    }

    /**
     * Voegt een film toe aan of verwijdert deze uit de favorieten (Toggle).
     */
    public function toggle(Request $request, Movie $movie): View|Response
    {
        abort_unless($movie->is_active, 404);

        $user = $request->user();
        $toggleResult = $user->favoriteMovies()->toggle($movie->id);

        if ($request->header('HX-Target') === 'favorite-card-'.$movie->id) {
            return response('');
        }

        $isFavorited = $toggleResult['attached'] !== [];
        $size = $request->input('size') === 'large' ? 'large' : 'default';

        return view('movies.partials.favorite-button', compact('movie', 'isFavorited', 'size'));
    }
}
