<!-- foreach + if else -->
<!-- is $movies niet leeg?? -->
@forelse($movies as $movie)

    {{-- Render de losse tabelrij (<tr>) voor deze specifieke film --}}
        @include('admin.partials.movie-row', ['movie' => $movie])

@empty

            {{-- Wordt automatisch getoond als $movies leeg is --}}
        <tr class="admin-empty-row">
            <td colspan="4" class="admin-empty-cell">
                Er zijn geen films gevonden.
            </td>
        </tr>

    @endforelse