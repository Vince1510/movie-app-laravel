<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Movie extends Model
{
    protected $attributes = [
        'is_active' => false,
    ];

    // {{-- OWASP Security: Mass Assignment Protection --}}
    // // {{-- Beschermt de database tegen kwaadwillende HTTP-requests (Mass Assignment Attacks). --}}
    // // {{-- Alleen de onderstaande kolommen mogen via Movie::create() of update() gevuld worden. --}}

    // $fillable voorkomt sql injectie
    protected $fillable = [
        'tmdb_id',
        'title',
        'overview',
        'poster_path',
        'genre',
        'is_active',
    ];

    // {{-- Data Integrity: Attribute Casting --}}
    // {{-- Zorgt ervoor dat 'is_active' uit SQLite altijd als een echte PHP boolean (true/false) --}}
    // {{-- komt dus 1 of 0 als boolean terug --}}
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // {{-- Database Relatie: Many-to-Many --}}
    // {{-- Koppelt de Movie aan de User via de tussen tabel 'movie_user'. --}}
    // {{-- Maakt $movie->favoritedBy mogelijk. --}}
    // film kan door meerdere gebruikers gefavoriteerd worden en een gebruiker kan meerdere films favoriet hebben
    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'movie_user');
    }
}