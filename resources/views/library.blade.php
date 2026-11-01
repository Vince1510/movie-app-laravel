<x-app-layout>
    <div class="page-vertical-padding">
        <div class="page-content-container">
            <h1 class="library-title">Mijn Lijst</h1>

            @if($movies->isEmpty())
                <div class="library-empty">
                    Je hebt nog geen favoriete films opgeslagen.
                </div>
            @else
                <div class="movie-grid">
                    @foreach($movies as $movie)
                        <div id="favorite-card-{{ $movie->id }}" class="library-card">
                            <a href="{{ route('movies.show', $movie) }}">
                                @if($movie->poster_path)
                                    <img src="https://image.tmdb.org/t/p/w500{{ $movie->poster_path }}" alt="{{ $movie->title }}"
                                        class="movie-poster">
                                @else
                                    <div class="library-poster-placeholder">Geen
                                        poster</div>
                                @endif
                                <div class="movie-card-details">
                                    <h2 class="library-card-title">{{ $movie->title }}</h2>
                                </div>
                            </a>

                            <!-- Knop om te verwijderen uit favorieten -->
                            <div class="library-actions">
                                <form>
                                    {{-- HTMX POST: muteert koppeltabel via aparte action en verwijdert element asynchroon uit
                                    DOM --}}
                                    <button type="button" hx-post="{{ route('movies.favorite', $movie) }}"
                                        hx-include="closest form" hx-target="#favorite-card-{{ $movie->id }}"
                                        hx-swap="outerHTML" class="library-remove-button">
                                        Verwijderen
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>