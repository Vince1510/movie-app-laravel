<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TmdbService
{
    /**
     * Zoek naar films op basis van een zoekterm.
     */
    public function search(string $query): array
    {
        return $this->request('/search/movie', ['query' => $query])->json('results', []);
    }

    /**
     * Haal de naam van het eerste genre op.
     */
    public function genre(string $tmdbId): ?string
    {
        return $this->request("/movie/{$tmdbId}")->json('genres.0.name');
    }

    /**
     * Haal de YouTube-sleutel op van de beste/officiële trailer.
     */
    public function trailerKey(string $tmdbId): ?string
    {
        $response = $this->request("/movie/{$tmdbId}/videos", [
            'include_video_language' => 'nl-NL,en-US,null',
        ]);

        $videos = collect($response->json('results', []))
            ->filter(fn($v) => ($v['site'] ?? null) === 'YouTube' && ($v['type'] ?? null) === 'Trailer' && !empty($v['key']));

        return $videos->firstWhere('official', true)['key']
            ?? $videos->first()['key']
            ?? null;
    }

    /**
     * Centrale HTTP request helper.
     */
    private function request(string $endpoint, array $query = [])
    {
        return Http::baseUrl(config('services.tmdb.url', 'https://api.themoviedb.org/3'))
            ->acceptJson()
            ->timeout(5)
            ->withQueryParameters([
                'api_key' => config('services.tmdb.key'),
                'language' => 'nl-NL',
                ...$query,
            ])
            ->get($endpoint);
    }
}
