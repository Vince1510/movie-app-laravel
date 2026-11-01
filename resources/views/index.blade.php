<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="utf-8">
    <title>MovieApp</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <script src="https://unpkg.com/htmx.org@1.9.10"></script>
</head>

<body class="browse-body">
    <noscript>
        <p role="alert">JavaScript is vereist voor interactieve acties op deze pagina. Schakel JavaScript in en laad de
            pagina opnieuw.</p>
    </noscript>

    <nav class="browse-navigation">
        <div class="browse-navigation-inner">
            <div class="browse-navigation-group">
                <a href="{{ route('home') }}" class="site-brand">
                    MovieApp
                </a>

                <a href="{{ route('library.index') }}" class="browse-navigation-link">
                    Mijn Lijst
                </a>

                {{-- Rollen & Rechten: admin dashboard link strikt afgeschermd op beheerrol --}}
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.movies.index') }}" class="browse-navigation-link">
                            Admin Scherm
                        </a>
                    @endif
                @endauth
            </div>

            <!-- Gebruikersmenu (Profiel / Inloggen) -->
            <div class="browse-navigation-actions">
                @auth
                    <a href="{{ route('profile.edit') }}" class="browse-navigation-link">
                        Naar Profiel
                    </a>
                @else
                    <div class="browse-navigation-guest-links">
                        <a href="{{ route('login') }}" class="browse-navigation-link">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="browse-register-link">
                                Registreren
                            </a>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="browse-main">
        @fragment('browse-content')
            <div id="browse-content">
                <div class="browse-intro">
                    <h1 class="browse-title">Films Ontdekken</h1>

                    {{-- Zoeken & Filteren: HTMX debounce (250ms) gecombineerd met gekozen genre via hx-include --}}
                    <form action="{{ route('home') }}" method="GET" class="browse-search" onsubmit="return false;">
                        @csrf

                        @if($selectedGenre)
                            <input type="hidden" name="genre" value="{{ $selectedGenre }}">
                        @endif
                        <div class="browse-search-wrapper">
                            <input id="movie-search" type="search" name="search" value="{{ $search }}"
                                placeholder="Typ om direct te zoeken naar films..." autocomplete="off"
                                hx-get="{{ route('home') }}" hx-trigger="input changed delay:250ms, search"
                                hx-target="#movie-grid-container" hx-swap="innerHTML" @if($selectedGenre)
                                hx-include="closest form" @endif class="browse-search-input">
                        </div>
                    </form>

                    {{-- Zoeken & Filteren: genre-filter stuurt actieve zoekterm mee via hx-include voor gecombineerde
                    filtering --}}
                    <div class="browse-genres">
                        <button type="button" hx-get="{{ route('home') }}"
                            hx-include="#movie-search:not(:placeholder-shown)" hx-target="#browse-content"
                            hx-swap="outerHTML" hx-push-url="true" @class([
                                'browse-genre',
                                'browse-genre--active' => empty($selectedGenre),
                                'browse-genre--inactive' => !empty($selectedGenre),
                            ])>
                            Alle
                        </button>

                        @foreach($genres as $genre)
                            <button type="button" hx-get="{{ route('home', ['genre' => $genre]) }}"
                                hx-include="#movie-search:not(:placeholder-shown)" hx-target="#browse-content"
                                hx-swap="outerHTML" hx-push-url="true" @class([
                                    'browse-genre',
                                    'browse-genre--active' => $selectedGenre === $genre,
                                    'browse-genre--inactive' => $selectedGenre !== $genre,
                                ])>
                                {{ $genre }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Film Overzicht Grid Container -->
                <div id="movie-grid-container">
                    @fragment('movie-grid')
                        <h2 class="browse-section-title">
                            Beschikbare Films
                        </h2>

                        <div class="movie-grid">
                            @forelse($movies as $movie)
                                <div class="movie-card">
                                    <div>
                                        @if($movie->poster_path)
                                            <a href="{{ route('movies.show', $movie) }}">
                                                <img src="https://image.tmdb.org/t/p/w500{{ $movie->poster_path }}"
                                                    alt="{{ $movie->title }}" class="movie-poster">
                                            </a>
                                        @else
                                            <div class="movie-poster-placeholder">
                                                Geen poster
                                            </div>
                                        @endif

                                        <div class="movie-card-details">
                                            <h3 class="movie-card-title">
                                                {{ $movie->title }}
                                            </h3>
                                        </div>
                                    </div>

                                    <!-- Hartje voor favorieten onderaan het kaartje -->
                                    <div class="movie-card-actions">
                                        @auth
                                            @include('movies.partials.favorite-button', [
                                                'movie' => $movie,
                                                'isFavorited' => auth()->user()->favoriteMovies->contains($movie->id),
                                                'size' => 'default',
                                            ])
                                        @else
                                            <a href="{{ route('login') }}" class="movie-favorite-link">
                                                ♡︎
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            @empty
                                <div class="browse-empty">
                                    Er zijn nog geen films gevonden.
                                </div>
                            @endforelse
                        </div>
                    @endfragment
                </div>
            </div>
        @endfragment
    </main>
</body>

</html>