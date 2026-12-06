{{-- <x-app-layout> vanuit app.blade.php --}}
    <x-app-layout>
        <div class="admin-container">

            <div class="admin-toolbar">
                <div>
                    <h1 class="admin-title">Film Beheer</h1>
                </div>
                {{-- hx-get gaat via web.php door naar de /app/Http/Controllers/Admin/MovieContoller.php om create() aan
                te roepen. --}}
                {{-- hx-target zoekt het id #modal-container--}}
                {{-- hx-swap="innerHTML": Vervangt de inhoud van de modal-container en toont de overlay zonder
                paginaload. --}}
                {{-- OWASP A01: De route 'admin.movies.create' is server-side beveiligd met admin-middleware. --}}
                <button type="button" hx-get="{{ route('admin.movies.create') }}" hx-target="#modal-container"
                    hx-swap="innerHTML" hx-disabled-elt="this"
                    class="admin-primary-add-button disabled:cursor-wait disabled:opacity-50">
                    <span>Film Toevoegen</span>
                </button>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead class="admin-table-heading">
                        <tr
                            class="border-b border-zinc-800 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                            <th class="py-3 px-4 w-16">Poster</th>
                            <th class="py-3 px-4 w-full">Titel</th>
                            <th class="admin-actions-cell py-3 px-4 text-right whitespace-nowrap">Acties</th>
                        </tr>
                    </thead>

                    {{-- id="movies-list": Dient als HTMX target wanneer er een nieuwe film wordt toegevoegd. --}}

                    {{-- hier worden films geladen op admin scherm--}}
                    <tbody id="movies-list" class="divide-y divide-zinc-800/60">
                        @include('admin.partials.movies-table-body', ['movies' => $movies])
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Lege container waarin HTMX dynamisch de create- of edit-modals injecteert. --}}
        <div id="modal-container"></div>
    </x-app-layout>