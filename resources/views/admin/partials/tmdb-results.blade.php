{{-- Loop door de zoekresultaten afkomstig van TmdbService --}}
@forelse($results as $result)
    <div class="tmdb-result">

        <div class="tmdb-result-content">
            @if(!empty($result['poster_path']))
                <img src="https://image.tmdb.org/t/p/w92{{ $result['poster_path'] }}" alt="{{ $result['title'] }}"
                    class="tmdb-result-poster">
            @else
                <div class="tmdb-result-poster-placeholder">N/A</div>
            @endif

            <div class="tmdb-result-title-wrap">
                <p class="tmdb-result-title">{{ $result['title'] }}</p>
            </div>
        </div>

        {{-- Formulier Data & HTMX Actieknoppen --}}
        <div class="tmdb-result-actions">
            {{-- velden die naar controllers worden verstuurd met hx-include --}}
            <input type="hidden" name="tmdb_id" value="{{ $result['id'] }}">
            <input type="hidden" name="title" value="{{ $result['title'] }}">
            <input type="hidden" name="overview" value="{{ $result['overview'] ?? '' }}">
            <input type="hidden" name="poster_path" value="{{ $result['poster_path'] ?? '' }}">

            {{-- Als $movie aanwezig is, bewerken we een bestaande film. --}}
            {{-- hx-put: Stuurt een PUT-request naar AdminMovieController@update(). --}}
            @if(isset($movie))
                <button type="button" hx-put="{{ route('admin.movies.update', $movie) }}"
                    hx-include="closest .tmdb-result-actions" hx-target="#movie-{{ $movie->id }}" hx-swap="outerHTML" {{--
                    hx-on::after-request: Sluit de modal automatisch bij een succesvolle respons. --}}
                    hx-on::after-request="if (event.detail.successful) document.getElementById('modal-container').innerHTML = ''"
                    hx-disabled-elt="this"
                    class="tmdb-result-button tmdb-result-button--edit disabled:cursor-wait disabled:opacity-50">
                    Aanpassen
                </button>
            @else
                {{-- hx-post: Stuurt een POST-request naar AdminMovieController@store(). --}}
                {{-- hx-swap="afterbegin": Voegt de nieuwe film-rij BOVENAAN de tabel in. --}}
                {{-- hx-on::after-request: Leegt de modal-container bij succes. --}}

                <button type="button" hx-post="{{ route('admin.movies.store') }}" hx-include="closest .tmdb-result-actions"
                    hx-target="#movies-list" hx-swap="afterbegin"
                    hx-on::after-request="if (event.detail.successful) document.getElementById('modal-container').innerHTML = ''"
                    hx-disabled-elt="this"
                    class="tmdb-result-button tmdb-result-button--add disabled:cursor-wait disabled:opacity-50">
                    + Toevoegen
                </button>
            @endif
        </div>
    </div>
@empty
    {{-- Fallback state als TMDB API geen zoekresultaten teruggeeft --}}
    <p class="admin-modal-empty">Geen films gevonden op TMDB.</p>
@endforelse