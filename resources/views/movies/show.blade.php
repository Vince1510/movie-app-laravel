<!-- detail page -->
<x-app-layout>
    <div class="page-vertical-padding">
        <div class="page-content-container">

            {{-- Terug-link naar het algemene overzicht --}}
            <a href="{{ route('home') }}" class="movie-back-link">
                &larr; Terug naar overzicht
            </a>

            <div class="movie-detail-card">
                <div class="movie-detail-layout">

                    {{-- Poster Kolom --}}
                    <div class="movie-detail-poster-column">
                        @if($movie->poster_path)
                            <img src="https://image.tmdb.org/t/p/w500{{ $movie->poster_path }}" alt="{{ $movie->title }}"
                                class="movie-detail-poster">
                        @else
                            <div class="movie-detail-poster-placeholder">
                                Geen poster beschikbaar
                            </div>
                        @endif
                    </div>

                    {{-- Content Kolom --}}
                    <div class="movie-detail-content">
                        <div>

                            <div class="movie-detail-meta">
                                @if($movie->genre)
                                    <span class="movie-genre-badge">
                                        {{ $movie->genre }}
                                    </span>
                                @endif
                            </div>

                            <h2 class="movie-detail-section-title">Samenvatting</h2>
                            <p class="movie-overview">
                                {{ $movie->overview ?? 'Geen beschrijving beschikbaar voor deze film.' }}
                            </p>

                            {{-- Wordt getoond als $showTrailer true is vanuit FavouriteController@show(). --}}
                            @if($showTrailer)
                                <div class="trailer-section">
                                    <h2 class="trailer-title">Trailer</h2>

                                    @if($trailerKey)
                                        <div class="trailer-frame">
                                            <iframe class="trailer-embed"
                                                src="https://www.youtube-nocookie.com/embed/{{ $trailerKey }}"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                                            </iframe>
                                        </div>
                                    @else
                                        <p class="trailer-empty">Er is geen trailer beschikbaar voor deze film.</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>