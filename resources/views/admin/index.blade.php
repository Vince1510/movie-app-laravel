<x-app-layout>
    <div class="admin-container">
        <!-- Header & Toolbar -->
        <div class="admin-toolbar">
            <div>
                <h1 class="admin-title">Film Beheer</h1>
                <p class="admin-subtitle">Beheer alle films, wijzig de zichtbaarheid of voeg nieuwe titels toe</p>
            </div>

            <!-- Knop die de Create Overlay inlaadt via HTMX -->
            <button type="button" hx-get="{{ route('admin.movies.create') }}" hx-target="#modal-container"
                hx-swap="innerHTML" class="admin-primary-add-button">
                <span>Film Toevoegen</span>
            </button>
        </div>

        <!-- Film Tabel -->
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead class="admin-table-heading">
                    <tr
                        class="border-b border-zinc-800 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                        <th class="py-3 px-4 w-16">Poster</th>
                        <th class="py-3 px-4 w-full">Titel</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Acties</th>
                    </tr>
                </thead>
                <tbody id="movies-list" class="divide-y divide-zinc-800/60">
                    @include('admin.partials.movies-table-body', ['movies' => $movies])
                </tbody>
            </table>
        </div>
    </div>

    <!-- Leeg container-element waar de overlays/modals in geladen worden -->
    <div id="modal-container"></div>
</x-app-layout>