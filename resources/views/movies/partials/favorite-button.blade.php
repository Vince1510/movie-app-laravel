{{-- id="favorite-button-{{ $movie->id }}": Unieke ID op basis van de film. --}}
<form id="favorite-button-{{ $movie->id }}" class="inline-form">

    {{-- hx-post: Stuurt een asynchroon POST-verzoek naar FavoriteController@toggle. --}}
    {{-- hx-swap="outerHTML": Vervangt het complete <form>-element door de nieuwe HTML uit de server-respons. --}}

        <button type="button" hx-post="{{ route('movies.favorite', $movie) }}"
            hx-target="#favorite-button-{{ $movie->id }}" hx-swap="outerHTML"
            hx-disabled-elt="this"
            class="movie-favorite disabled:cursor-wait disabled:opacity-50">

            {{-- Dynamische weergave van de status (Gevuld hartje bij favoriet, leeg hartje indien niet) --}}
            {{ $isFavorited ? '♥︎' : '♡︎' }}
        </button>
    </form>