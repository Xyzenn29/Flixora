<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'genre',
        'duration',
        'poster',
        'trailer_url',
        'synopsis',
        'year',
    ];

    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating');
    }

    // Accessor for poster URL - handles both external URLs and local storage
    public function getPosterUrlAttribute()
    {
        if (filter_var($this->poster, FILTER_VALIDATE_URL)) {
            // If it's a URL, return as is
            return $this->poster;
        }
        // If it's a local file path, return storage URL
        return asset('storage/' . $this->poster);
    }
}
