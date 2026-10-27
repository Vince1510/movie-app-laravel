<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchTmdbRequest;
use App\Http\Requests\StoreMovieRequest;
use App\Models\Movie;
use App\Services\TmdbService;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\Response;

class MovieController extends Controller
{
    /**
     * Toont het overzicht van alle opgeslagen films op het admin dashboard.
     */
    public function index(): View
    {
        return view('admin.index', [
            'movies' => Movie::latest()->get(),
        ]);
    }

    /**
     * Geeft de HTMX partial terug voor de 'Nieuwe Film' modal overlay.
     */
    public function create(): View
    {
        return view('admin.partials.create-modal');
    }

    /**
     * Zoekt live naar films via de TMDB API op basis van de ingevoerde zoekterm.
     */
    public function searchTmdb(SearchTmdbRequest $request, TmdbService $tmdbService): View
    {
        $query = $request->validated('search') ?? '';
        $movie = Movie::find($request->validated('movie_id'));

        if (mb_strlen($query) < 2) {
            return view('admin.partials.tmdb-results', ['results' => [], 'movie' => $movie]);
        }

        $results = $tmdbService->search($query);

        return view('admin.partials.tmdb-results', compact('results', 'movie'));
    }

    /**
     * Slaat een gekozen TMDB film op in de lokale database (of ververst deze).
     */
    public function store(StoreMovieRequest $request, TmdbService $tmdbService): View|Response
    {
        $attributes = $this->movieAttributes($request, $tmdbService);
        $movie = Movie::updateOrCreate(['tmdb_id' => $attributes['tmdb_id']], $attributes);

        return $this->respondWithRow($movie);
    }

    /**
     * Geeft de HTMX partial terug voor de 'Film Bewerken' modal overlay.
     */
    public function edit(Movie $movie): View
    {
        return view('admin.partials.edit-modal', compact('movie'));
    }

    /**
     * Zoekt op basis van de ingevoerde gegevens de gekozen film op via TMDB
     * en werkt de film in de database bij met alle nieuwe TMDB-gegevens inclusief genre.
     */
    public function update(
        StoreMovieRequest $request,
        Movie $movie,
        TmdbService $tmdbService,
    ): View|Response {
        $movie->update($this->movieAttributes($request, $tmdbService));

        return $this->respondWithRow($movie);
    }

    public function toggleStatus(Movie $movie): View|Response
    {
        $movie->is_active = ! $movie->is_active;
        $movie->save();

        return $this->respondWithRow($movie);
    }

    /**
     * Verwijdert een film uit de database.
     */
    public function destroy(Movie $movie): Response
    {
        $movie->delete();

        return $this->respondWithRow();
    }

    private function respondWithRow(?Movie $movie = null): View|Response
    {
        return $movie === null
            ? response('')
            : view('admin.partials.movie-row', compact('movie'));
    }

    /**
     * @return array<string, mixed>
     */
    private function movieAttributes(StoreMovieRequest $request, TmdbService $tmdbService): array
    {
        $attributes = $request->validated();

        if (blank($attributes['genre'] ?? null)) {
            $attributes['genre'] = $tmdbService->genre($attributes['tmdb_id']);
        }

        return $attributes;
    }
}
