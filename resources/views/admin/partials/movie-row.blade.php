<!-- Uniek id per $movie -->
<tr id="movie-{{ $movie->id }}" class="admin-movie-row">

    {{-- Poster Kolom: Wel/Geen Poster van TMDB --}}
    <td class="admin-cell">
        @if($movie->poster_path)
            <img src="https://image.tmdb.org/t/p/w92{{ $movie->poster_path }}" alt="{{ $movie->title }}"
                class="admin-poster">
        @else
            <div class="admin-poster-placeholder">
                <span class="text-zinc-500 text-lg">🎬</span>
            </div>
        @endif
    </td>

    {{-- Film Titel --}}
    <td class="admin-movie-title">
        <span class="block font-medium text-white truncate max-w-md">{{ $movie->title }}</span>
    </td>

    {{-- Actieknoppen --}}
    <td class="admin-actions-cell admin-cell text-right whitespace-nowrap">
        <div class="inline-flex items-center gap-2">
            {{-- hx-post: Stuurt een POST-request naar AdminMovieController@toggleStatus(). --}}
            {{-- Stuurt automatisch de X-CSRF-TOKEN mee vanuit de

            <body> tag. --}}
                <button type="button" hx-post="{{ route('admin.movies.toggle-status', $movie) }}"
                    hx-target="#movie-{{ $movie->id }}" hx-swap="outerHTML" hx-disabled-elt="this"
                    class="p-2 bg-zinc-800/50 hover:bg-zinc-700 transition-colors disabled:cursor-wait disabled:opacity-50">
                    {{ $movie->is_active ? '✅' : '❌' }}
                </button>

                {{-- hx-get: Haalt asynchroon het 'edit-modal.blade.php' op van de gekozen $movie --}}
                {{-- hx-target: Plaatst de modal in de <div id="modal-container"> op de hoofdpagina. --}}
                    {{-- hx-swap="innerHTML": Laad de content in de container zonder pagina-reload --}}
                    <button type="button" hx-get="{{ route('admin.movies.edit', $movie) }}" hx-target="#modal-container"
                    hx-swap="innerHTML" hx-disabled-elt="this" title="Bewerken"
                        class="p-2 bg-zinc-800/50 hover:bg-zinc-700 transition-colors disabled:cursor-wait disabled:opacity-50">
                        ✏️
                    </button>

                    {{-- HTMX Delete (DELETE Request) --}}
                    {{-- hx-delete: Stuurt een HTTP DELETE-request naar AdminMovieController@destroy(). --}}
                    {{-- hx-confirm: Ingebouwde HTMX JavaScript dialog --}}
                    {{-- hx-swap="outerHTML": De server retourneert een lege respons (200 OK), waarna --}}
                    {{-- HTMX de complete tr uit de DOM verwijdert. --}}
                    <button type="button" hx-delete="{{ route('admin.movies.destroy', $movie) }}"
                        hx-target="#movie-{{ $movie->id }}" hx-swap="outerHTML" hx-disabled-elt="this"
                        hx-confirm="Weet je zeker dat je '{{ $movie->title }}' wilt verwijderen?" title="Verwijderen"
                        class="p-2 bg-zinc-800/50 hover:bg-zinc-700 transition-colors disabled:cursor-wait disabled:opacity-50">
                        🗑️
                    </button>

                </div>
    </td>
</tr>