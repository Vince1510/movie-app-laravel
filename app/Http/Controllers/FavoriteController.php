<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Services\TmdbService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        
        $movies = $request->user()
            ->favoriteMovies()
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('library', compact('movies'));
    }

    public function show(Movie $movie, TmdbService $tmdbService): View
    {
        abort_unless($movie->is_active, 404);

        $user = auth()->user();

        
        $showTrailer = false;
        $trailerKey = null;

        if ($user && $user->favoriteMovies()->count() >= 4) {
            $showTrailer = true;
            $trailerKey = $tmdbService->trailerKey($movie->tmdb_id);
        }

        $isFavorited = $user ? $user->favoriteMovies()->whereKey($movie->id)->exists() : false;

        return view('movies.show', compact('movie', 'showTrailer', 'trailerKey', 'isFavorited'));
    }

    public function toggle(Request $request, Movie $movie): View|Response
    {
        abort_unless($movie->is_active, 404);

        
        $result = $request->user()->favoriteMovies()->toggle($movie->id);

        if ($request->header('HX-Target') === "favorite-card-{$movie->id}") {
            return response('');
        }

        $isFavorited = !empty($result['attached']);
        $size = $request->input('size') === 'large' ? 'large' : 'default';

        return view('movies.partials.favorite-button', compact('movie', 'isFavorited', 'size'));
    }
}
