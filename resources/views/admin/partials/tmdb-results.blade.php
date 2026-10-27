@forelse($results as $result)
    <div
        class="tmdb-result">
        <div class="tmdb-result-content">
            @if(!empty($result['poster_path']))
                <img src="https://image.tmdb.org/t/p/w92{{ $result['poster_path'] }}" alt="{{ $result['title'] }}"
                    class="tmdb-result-poster">
            @else
                <div
                    class="tmdb-result-poster-placeholder">
                    N/A
                </div>
            @endif

            <div class="tmdb-result-title-wrap">
                <p class="tmdb-result-title">{{ $result['title'] }}</p>
            </div>
        </div>

        <form class="tmdb-result-form">
            @csrf
            <input type="hidden" name="tmdb_id" value="{{ $result['id'] }}">
            <input type="hidden" name="title" value="{{ $result['title'] }}">
            <input type="hidden" name="overview" value="{{ $result['overview'] ?? '' }}">
            <input type="hidden" name="poster_path" value="{{ $result['poster_path'] ?? '' }}">

            <button
                type="button"
                @if (isset($movie))
                    hx-put="{{ route('admin.movies.update', $movie) }}"
                    hx-target="#movie-{{ $movie->id }}"
                    hx-swap="outerHTML"
                @else
                    hx-post="{{ route('admin.movies.store') }}"
                    hx-target="#movies-list"
                    hx-swap="afterbegin"
                @endif
                hx-include="closest form"
                hx-on::after-request="if (event.detail.successful) document.getElementById('modal-container').innerHTML = ''"
                class="tmdb-result-button {{ isset($movie) ? 'tmdb-result-button--edit' : 'tmdb-result-button--add' }}">
                {{ isset($movie) ? 'Aanpassen' : '+ Toevoegen' }}
            </button>
        </form>
    </div>
@empty
    <p class="admin-modal-empty">Geen films gevonden op TMDB.</p>
@endforelse