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
    public function index(): View
    {
        return view('admin.index', [
            'movies' => Movie::latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.partials.create-modal');
    }

    public function searchTmdb(SearchTmdbRequest $request, TmdbService $tmdbService): View
    {
        $query = $request->validated('search');
        $movie = $request->filled('movie_id') ? Movie::find($request->validated('movie_id')) : null;

        $results = $query ? $tmdbService->search($query) : [];

        return view('admin.partials.tmdb-results', compact('results', 'movie'));
    }

    public function store(StoreMovieRequest $request, TmdbService $tmdbService): View|Response
    {
        $attributes = $this->movieAttributes($request, $tmdbService);
        $movie = Movie::updateOrCreate(['tmdb_id' => $attributes['tmdb_id']], $attributes);

        return $this->respondWithRow($movie);
    }

    public function edit(Movie $movie): View
    {
        // OWASP A01: Broken Access Control -> Garandeert dat alleen ingelogde admins de edit-modal kunnen opvragen
        abort_unless(auth()->user()?->isAdmin(), 403, 'Toegang geweigerd');

        return view('admin.partials.edit-modal', compact('movie'));
    }

    public function update(
        StoreMovieRequest $request,
        Movie $movie,
        TmdbService $tmdbService,
    ): View|Response {
        // OWASP A01: Broken Access Control -> Voorkomt dat niet-admins via cURL/Postman requests sturen
        abort_unless($request->user()?->isAdmin(), 403, 'Toegang geweigerd');

        $movie->update($this->movieAttributes($request, $tmdbService));

        return $this->respondWithRow($movie);
    }

    public function toggleStatus(Movie $movie): View|Response
    {
        // OWASP A01: Broken Access Control -> Controleert beheerdersrechten bij status-switch
        abort_unless(auth()->user()?->isAdmin(), 403, 'Toegang geweigerd');

        $movie->is_active = !$movie->is_active;
        $movie->save();

        return $this->respondWithRow($movie);
    }

    public function destroy(Movie $movie): Response
    {
        // OWASP A01: Broken Access Control -> Afgeschermde verwijder-actie
        abort_unless(auth()->user()?->isAdmin(), 403, 'Toegang geweigerd');

        $movie->delete();

        return $this->respondWithRow();
    }

    private function respondWithRow(?Movie $movie = null): View|Response
    {
        return $movie === null
            ? response('')
            : view('admin.partials.movie-row', compact('movie'));
    }

    private function movieAttributes(StoreMovieRequest $request, TmdbService $tmdbService): array
    {
        $attributes = $request->validated();

        if (blank($attributes['genre'] ?? null)) {
            $attributes['genre'] = $tmdbService->genre($attributes['tmdb_id']);
        }

        return $attributes;
    }
}