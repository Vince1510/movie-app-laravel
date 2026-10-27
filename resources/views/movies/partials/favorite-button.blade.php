<form
    id="favorite-button-{{ $movie->id }}"
    class="inline-form">
    @csrf
    <input type="hidden" name="size" value="{{ $size }}">

    <button
        type="button"
        hx-post="{{ route('movies.favorite', $movie) }}"
        hx-include="closest form"
        hx-target="#favorite-button-{{ $movie->id }}"
        hx-swap="outerHTML"
        class="movie-favorite {{ $size === 'large' ? 'movie-favorite--large' : '' }}"
        title="{{ $isFavorited ? 'Verwijder uit favorieten' : 'Toevoegen aan favorieten' }}">
        {{ $isFavorited ? '♥︎' : '♡︎' }}
    </button>
</form>
