<?php

use App\Services\TmdbService;
use Illuminate\Support\Facades\Http;

it('caches repeated TMDB searches', function () {
    Http::fake([
        '*/search/movie*' => Http::response([
            'results' => [
                ['id' => 123, 'title' => 'Interstellar'],
            ],
        ]),
    ]);

    $tmdbService = app(TmdbService::class);

    expect($tmdbService->search('Interstellar'))
        ->toEqual([['id' => 123, 'title' => 'Interstellar']])
        ->and($tmdbService->search('Interstellar'))
        ->toEqual([['id' => 123, 'title' => 'Interstellar']]);

    Http::assertSentCount(1);
});

it('caches TMDB responses without a trailer', function () {
    Http::fake([
        '*/movie/123/videos*' => Http::response(['results' => []]),
    ]);

    $tmdbService = app(TmdbService::class);

    expect($tmdbService->trailerKey('123'))->toBeNull()
        ->and($tmdbService->trailerKey('123'))->toBeNull();

    Http::assertSentCount(1);
});
