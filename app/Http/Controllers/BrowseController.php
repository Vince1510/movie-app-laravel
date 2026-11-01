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

        // Zoeken & Filteren gecombineerd: vrije tekst in meerdere kolommen (OR) + filter op genre (AND)
        $movies = Movie::query()
            ->where('is_active', true)
            ->when($selectedGenre, function ($query, $genre) {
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
            ->flatMap(fn($genreString) => explode(', ', $genreString))
            ->unique()
            ->sort()
            ->values();

        $fragment = $request->header('HX-Target') === 'movie-grid-container'
            ? 'movie-grid'
            : 'browse-content';

        // HTMX partial rendering: retourneert alleen het vereiste fragment bij live requests
        return view('index', compact('movies', 'genres', 'selectedGenre', 'search'))
            ->fragmentIf($request->hasHeader('HX-Request'), $fragment);
    }
}

