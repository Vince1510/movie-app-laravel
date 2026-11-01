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

        {{-- Verborgen data-container (geen form tag meer nodig) --}}
        <div class="tmdb-result-actions">
            <input type="hidden" name="tmdb_id" value="{{ $result['id'] }}">
            <input type="hidden" name="title" value="{{ $result['title'] }}">
            <input type="hidden" name="overview" value="{{ $result['overview'] ?? '' }}">
            <input type="hidden" name="poster_path" value="{{ $result['poster_path'] ?? '' }}">

            @if(isset($movie))
                {{-- Bewerken mode: PUT naar update route --}}
                <button type="button" hx-put="{{ route('admin.movies.update', $movie) }}"
                    hx-include="closest .tmdb-result-actions" hx-target="#movie-{{ $movie->id }}" hx-swap="outerHTML"
                    hx-on::after-request="if (event.detail.successful) document.getElementById('modal-container').innerHTML = ''"
                    class="tmdb-result-button tmdb-result-button--edit">
                    Aanpassen
                </button>
            @else
                {{-- Toevoegen mode: POST naar store route --}}
                <button type="button" hx-post="{{ route('admin.movies.store') }}" hx-include="closest .tmdb-result-actions"
                    hx-target="#movies-list" hx-swap="afterbegin"
                    hx-on::after-request="if (event.detail.successful) document.getElementById('modal-container').innerHTML = ''"
                    class="tmdb-result-button tmdb-result-button--add">
                    + Toevoegen
                </button>
            @endif
        </div>
    </div>
@empty
    <p class="admin-modal-empty">Geen films gevonden op TMDB.</p>
@endforelse