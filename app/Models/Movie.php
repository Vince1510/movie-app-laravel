<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Movie extends Model
{
    // Status Toggle: nieuwe titels zijn standaard inactief tot beheerder deze activeert
    protected $attributes = [
        'is_active' => false,
    ];

    // OWASP Mass Assignment: uitsluitend veilige attributen toelaten voor mutaties via Eloquent
    protected $fillable = [
        'tmdb_id',
        'title',
        'overview',
        'poster_path',
        'genre',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'movie_user');
    }
}
