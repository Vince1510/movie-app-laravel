@forelse($movies as $movie)
    @include('admin.partials.movie-row', ['movie' => $movie])
@empty
    <tr class="admin-empty-row">
        <td colspan="4" class="admin-empty-cell">
            Er zijn geen films gevonden.
        </td>
    </tr>
@endforelse
