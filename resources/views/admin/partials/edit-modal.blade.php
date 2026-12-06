<div class="admin-modal-backdrop">
    <div class="admin-modal-card">
        {{-- Modal Sluiten Button: Leegt de modal-container via DOM manipulation --}}
        <button type="button" onclick="document.getElementById('modal-container').innerHTML = ''"
            class="admin-modal-close admin-modal-close--interactive">✕</button>

        <h2 class="admin-modal-title admin-modal-title--edit">Film Bewerken</h2>
        <p class="admin-modal-subtitle">Huidige film: <span class="admin-modal-movie-title">{{ $movie->title }}</span>
        </p>

        <div class="admin-modal-search-wrap">

            {{-- hx-get: Stuurt het zoekverzoek naar AdminMovieController@searchTmdb(). --}}
            {{-- hx-vals: Voegt de ID van de huidige film mee als vaste JSON-parameter ('movie_id'). --}}
            {{-- - input changed delay:300ms: Debounced zoeken bij typen. --}}
            {{-- - load: Voert DIRECT een zoekopdracht uit zodra de modal wordt ingeladen! --}}
            <input type="text" name="search" value="{{ $movie->title }}" placeholder="Zoek een nieuwe filmtitel..."
                hx-get="{{ route('admin.tmdb.search') }}" hx-vals='{"movie_id": "{{ $movie->id }}"}'
                hx-trigger="input changed delay:300ms, search, load" hx-target="#tmdb-results"
                class="admin-modal-search" autofocus>
        </div>

        <div id="tmdb-results" class="admin-modal-results">
            <p class="admin-modal-empty">Typ een titel om te zoeken...</p>
        </div>
    </div>
</div>