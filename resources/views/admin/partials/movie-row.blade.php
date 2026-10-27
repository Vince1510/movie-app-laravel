<tr id="movie-{{ $movie->id }}" class="admin-movie-row">
    <td class="admin-cell">
        @if($movie->poster_path)
            <img src="https://image.tmdb.org/t/p/w92{{ $movie->poster_path }}" class="admin-poster">
        @else
            <div class="admin-poster-placeholder">N/A</div>
        @endif
    </td>
    <td class="admin-movie-title">{{ $movie->title }}</td>
    <td class="admin-row-actions">
        <form class="inline-form">
            @csrf
            <button type="button" hx-post="{{ route('admin.movies.toggle-status', $movie) }}" hx-include="closest form"
                hx-target="#movie-{{ $movie->id }}" hx-swap="outerHTML"
                @class([
                    'admin-action',
                    'admin-action--status',
                    'admin-action--status-active' => $movie->is_active,
                    'admin-action--status-inactive' => !$movie->is_active,
                ])>
                {{ $movie->is_active ? 'Actief' : 'Inactief' }}
            </button>
        </form>

        <!-- Bewerken Knop (Laadt de modal in via HTMX) -->
        <button type="button" hx-get="{{ route('admin.movies.edit', $movie) }}" hx-target="#modal-container"
            hx-swap="innerHTML" class="admin-action admin-action--edit">
            Bewerken
        </button>

        <!-- Verwijderen Knop -->
        <button type="button" hx-delete="{{ route('admin.movies.destroy', $movie) }}"
            hx-target="#movie-{{ $movie->id }}" hx-swap="outerHTML"
            hx-confirm="Weet je zeker dat je deze film wilt verwijderen?" class="admin-action admin-action--delete">
            Verwijderen
        </button>
    </td>
</tr>