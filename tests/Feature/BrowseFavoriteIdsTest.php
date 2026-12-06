<?php

use App\Models\Movie;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('fetches favorite IDs once when rendering browse movies', function () {
    $user = User::create([
        'name' => 'Movie Fan',
        'email' => 'fan@example.test',
        'password' => 'password',
    ]);

    $favorite = Movie::create([
        'tmdb_id' => '1001',
        'title' => 'Favorite Film',
        'overview' => 'Overview',
        'genre' => 'Drama',
        'is_active' => true,
    ]);

    Movie::create([
        'tmdb_id' => '1002',
        'title' => 'Other Film',
        'overview' => 'Overview',
        'genre' => 'Drama',
        'is_active' => true,
    ]);

    $user->favoriteMovies()->attach($favorite);

    $favoriteQueries = 0;

    DB::listen(function (QueryExecuted $query) use (&$favoriteQueries) {
        if (str_contains($query->sql, 'movie_user')) {
            $favoriteQueries++;
        }
    });

    $response = $this->actingAs($user)->get(route('home'));

    $response->assertOk()
        ->assertSee('♥︎', false)
        ->assertSee('♡︎', false);

    expect($favoriteQueries)->toBe(1);
});
