<div class="admin-modal-backdrop">
    <div class="admin-modal-card">
        <button type="button" onclick="document.getElementById('modal-container').innerHTML = ''"
            class="admin-modal-close admin-modal-close--interactive">✕</button>

        <h2 class="admin-modal-title admin-modal-title--edit">Film Bewerken</h2>
        <p class="admin-modal-subtitle">Huidige film: <span
                class="admin-modal-movie-title">{{ $movie->title }}</span></p>

        <!-- Live Zoekveld met movie_id meegegeven -->
        <div class="admin-modal-search-wrap">
            <input type="text" name="search" value="{{ $movie->title }}" placeholder="Zoek een nieuwe filmtitel..."
                hx-get="{{ route('admin.tmdb.search') }}" hx-vals='{"movie_id": "{{ $movie->id }}"}'
                hx-trigger="keyup changed delay:300ms, search, load" hx-target="#tmdb-results"
                class="admin-modal-search"
                autofocus>
        </div>

        <div id="tmdb-results" class="admin-modal-results">
            <p class="admin-modal-empty">Typ een titel om te zoeken...</p>
        </div>
    </div>
</div>