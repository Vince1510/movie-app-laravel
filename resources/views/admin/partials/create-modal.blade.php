<div class="admin-modal-backdrop">
    <div class="admin-modal-card">
        <button type="button" onclick="document.getElementById('modal-container').innerHTML = ''"
            class="admin-modal-close">✕</button>

        <h2 class="admin-modal-title">Film Zoeken op TMDB & Toevoegen</h2>

        <div class="admin-modal-search-wrap">
            <input type="text" name="search" placeholder="Typ een filmtitel (bijv. Interstellar)..."
                hx-get="{{ route('admin.tmdb.search') }}"
                hx-trigger="input changed delay:300ms, search"
                hx-target="#tmdb-results"
                class="admin-modal-search"
                autofocus>
        </div>

        <div id="tmdb-results" class="admin-modal-results">
            <p class="admin-modal-empty">Typ een titel om te zoeken...</p>
        </div>
    </div>
</div>