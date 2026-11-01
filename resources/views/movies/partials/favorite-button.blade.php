<form id="favorite-button-{{ $movie->id }}" class="inline-form">
    <button type="button" hx-post="{{ route('movies.favorite', $movie) }}" hx-target="#favorite-button-{{ $movie->id }}"
        hx-swap="outerHTML" class="movie-favorite">
        {{ $isFavorited ? '♥︎' : '♡︎' }}
    </button>
</form>