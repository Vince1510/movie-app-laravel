<tr id="movie-{{ $movie->id }}" class="admin-movie-row">
    {{-- Poster --}}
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

    {{-- Titel & Genre --}}
    <td class="admin-movie-title">
        <span class="block font-medium text-white truncate max-w-md">{{ $movie->title }}</span>
        @if($movie->genre)
            <span class="block text-xs text-zinc-400 mt-0.5">{{ $movie->genre }}</span>
        @endif
    </td>

    {{-- Acties --}}
    <td class="admin-cell text-right whitespace-nowrap">
        <div class="inline-flex items-center gap-2">

            {{-- Status Toggle --}}
            <button type="button" hx-post="{{ route('admin.movies.toggle-status', $movie) }}"
                hx-target="#movie-{{ $movie->id }}" hx-swap="outerHTML" title="Status wijzigen"
                class="p-2 rounded-lg bg-zinc-800/50 hover:bg-zinc-700 transition-colors">
                {{ $movie->is_active ? '✅' : '❌' }}
            </button>

            {{-- Bewerken --}}
            <button type="button" hx-get="{{ route('admin.movies.edit', $movie) }}" hx-target="#modal-container"
                hx-swap="innerHTML" title="Bewerken"
                class="p-2 rounded-lg bg-zinc-800/50 hover:bg-zinc-700 transition-colors">
                ✏️
            </button>

            {{-- Verwijderen --}}
            <button type="button" hx-delete="{{ route('admin.movies.destroy', $movie) }}"
                hx-target="#movie-{{ $movie->id }}" hx-swap="outerHTML"
                hx-confirm="Weet je zeker dat je '{{ $movie->title }}' wilt verwijderen?" title="Verwijderen"
                class="p-2 rounded-lg bg-zinc-800/50 hover:bg-zinc-700 transition-colors">
                🗑️
            </button>

        </div>
    </td>
</tr>