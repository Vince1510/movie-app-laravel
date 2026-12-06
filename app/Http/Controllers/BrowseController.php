<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrowseMoviesRequest;
use App\Models\Movie;
use Illuminate\Contracts\View\View;

class BrowseController extends Controller
{
    public function index(BrowseMoviesRequest $request): View|string
    {
        $filters = $request->validated();
        $search = $filters['search'] ?? '';
        $selectedGenre = $filters['genre'] ?? null;

        $user = $request->user();
        $favoriteIds = $user === null
            ? []
            : $user->favoriteMovies()->pluck('movies.id')->all();

        $movies = Movie::query()
            ->where('is_active', true)
            ->when($selectedGenre, function ($query, $genre) {
                // laravel eloquent voorkomt hier een SQL injectie
                $query->where('genre', 'LIKE', "%{$genre}%");
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'LIKE', "%{$search}%")
                        ->orWhere('overview', 'LIKE', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $genres = Movie::where('is_active', true)
            ->whereNotNull('genre')
            ->pluck('genre')
            ->flatMap(fn ($genreString) => explode(', ', $genreString))
            ->unique()
            ->sort()
            ->values();

        // Kijken welk HTMX element het verzoek heeft getriggerd
        $fragment = $request->header('HX-Target') === 'movie-grid-container'
            ? 'movie-grid'       // Alleen het blok met het film-raster
            : 'browse-content';  // Het blok inclusief zoekbalk & genre-knoppen

        // 2. Geef de view terug, maar 'knip' het fragment eruit als het een HTMX verzoek is
        return view('index', compact('movies', 'genres', 'selectedGenre', 'search', 'favoriteIds'))
            ->fragmentIf($request->hasHeader('HX-Request'), $fragment);
    }
}
