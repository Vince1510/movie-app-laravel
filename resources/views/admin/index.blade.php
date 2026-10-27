<x-app-layout>
    <div class="admin-container">
        <div class="admin-heading-row">
            <h1 class="admin-title">Film Beheer</h1>

            <!-- Knop die de Create Overlay inlaadt via HTMX -->
            <button hx-get="{{ route('admin.movies.create') }}" hx-target="#modal-container" hx-swap="innerHTML"
                class="admin-add-button">
                +
            </button>
        </div>



        <!-- Film Tabel -->
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead class="admin-table-heading">
                    <tr>
                        <th class="admin-cell">Poster</th>
                        <th class="admin-cell">Titel</th>
                        <th class="admin-actions-heading">Acties</th>
                    </tr>
                </thead>
                <tbody id="movies-list">
                    @forelse($movies as $movie)
                        @include('admin.partials.movie-row', ['movie' => $movie])
                    @empty
                        <tr class="admin-empty-row">
                            <td colspan="3" class="admin-empty-cell">
                                Er zijn nog geen films toegevoegd.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>



    <!-- Leeg container-element waar de overlays/modals in geladen worden -->
    <div id="modal-container"></div>
</x-app-layout>