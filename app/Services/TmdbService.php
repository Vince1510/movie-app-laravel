<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

// OTAP: externe endpoints en secrets centraal beheerd via config/services.php en .env
class TmdbService
{
    public function search(string $query): array
    {
        return $this->request('/search/movie', ['query' => $query])->json('results', []);
    }

    public function genre(string $tmdbId): ?string
    {
        return $this->request("/movie/{$tmdbId}")->json('genres.0.name');
    }

    public function trailerKey(string $tmdbId): ?string
    {
        $videos = $this->request("/movie/{$tmdbId}/videos", [
            'include_video_language' => 'nl-NL,en-US,null',
        ])->json('results', []);

        foreach ($videos as $video) {
            $isYouTube = ($video['site'] ?? '') === 'YouTube';
            $isTrailer = ($video['type'] ?? '') === 'Trailer';

            if ($isYouTube && $isTrailer) {
                return $video['key'] ?? null;
            }
        }

        return null;
    }

    private function request(string $endpoint, array $query = [])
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
