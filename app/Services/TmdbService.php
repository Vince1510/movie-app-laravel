<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TmdbService
{
    public function search(string $query): array
    {
        return Cache::remember(
            'tmdb:search:'.hash('sha256', $query),
            now()->addMinutes(10),
            fn (): array => $this->request('/search/movie', ['query' => $query])
                ->throw()
                ->json('results', []),
        );
    }

    public function genre(string $tmdbId): ?string
    {
        $cached = Cache::remember(
            "tmdb:movie:{$tmdbId}:genre",
            now()->addDay(),
            fn (): array => [
                'genre' => $this->request("/movie/{$tmdbId}")
                    ->throw()
                    ->json('genres.0.name'),
            ],
        );

        return $cached['genre'];
    }

    public function trailerKey(string $tmdbId): ?string
    {
        $cached = Cache::remember(
            "tmdb:movie:{$tmdbId}:trailer",
            now()->addDay(),
            function () use ($tmdbId): array {
                $videos = $this->request("/movie/{$tmdbId}/videos", [
                    'include_video_language' => 'nl-NL,en-US,null',
                ])->throw()->json('results', []);

                foreach ($videos as $video) {
                    $isYouTube = ($video['site'] ?? '') === 'YouTube';
                    $isTrailer = ($video['type'] ?? '') === 'Trailer';

                    if ($isYouTube && $isTrailer) {
                        return ['key' => $video['key'] ?? null];
                    }
                }

                return ['key' => null];
            },
        );

        return $cached['key'];
    }

    private function request(string $endpoint, array $query = []): Response
    {
        return Http::baseUrl(config('services.tmdb.url', 'https://api.themoviedb.org/3'))
            ->acceptJson()
            ->timeout(5)
            ->get($endpoint, [
                'api_key' => config('services.tmdb.key'),
                'language' => 'nl-NL',
                ...$query,
            ]);
    }
}
