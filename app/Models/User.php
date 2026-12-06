<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // {{-- OWASP A01 / Data Privacy: Sensitive Data Hiding --}}
    // {{-- Verbergt het gehashte wachtwoord en de remember_token wanneer het User model --}}
    // {{-- wordt omgezet naar JSON of gekoppeld aan API/views. Voorkomt datalekken. --}}
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    // {{-- Helper-methode voor admin check bool true of false --}}
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    // {{-- Koppelt de User aan Movie via de tussen tabel 'movie_user'. --}}
    // {{-- withTimestamps(): Houdt automatisch created_at/updated_at bij op het moment van liken. --}}
    public function favoriteMovies()
    {
        return $this->belongsToMany(Movie::class, 'movie_user')->withTimestamps();
    }
}