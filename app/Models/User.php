<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // OWASP Mass Assignment: is_admin expliciet uitgesloten om privilege escalation te voorkomen
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            // Rollen & Rechten: typecast naar boolean voor strikte rolvalidatie
            'is_admin' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function favoriteMovies()
    {
        return $this->belongsToMany(Movie::class, 'movie_user')->withTimestamps();
    }
}
