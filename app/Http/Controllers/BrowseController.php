<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrowseMoviesRequest;
use App\Models\Movie;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class BrowseController extends Controller
{
    public function index(BrowseMoviesRequest $request): View|string
    {
        $filters = $request->validated();
        $search = $filters['search'] ?? '';
        $selectedGenre = $filters['genre'] ?? null;

        $movies = Movie::query()
            ->where('is_active', true)
            ->when($selectedGenre, fn (Builder $query): Builder => $query->where('genre', 'LIKE', '%'.$selectedGenre.'%'))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'LIKE', "%{$search}%")
                        ->orWhere('overview', 'LIKE', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $genres = Movie::query()
            ->where('is_active', true)
            ->whereNotNull('genre')
            ->pluck('genre')
            ->flatMap(fn (string $genre): array => explode(', ', $genre))
            ->unique()
            ->sort()
            ->values();

        return view('index', compact('movies', 'genres', 'selectedGenre', 'search'))
            ->fragmentIf($request->hasHeader('HX-Request'), 'browse-content');
    }
}
