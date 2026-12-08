<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anime extends Model
{
    protected $fillable = ['title', 'slug', 'alternate_title', 'synopsis', 'genres', 'poster_path', 'backdrop_path', 'status', 'release_year', 'is_featured'];

    protected function casts(): array
    {
        return ['genres' => 'array', 'is_featured' => 'boolean'];
    }

    public function seasons()
    {
        return $this->hasMany(Season::class)->orderBy('number');
    }

    public function episodes()
    {
        return $this->hasManyThrough(Episode::class, Season::class);
    }

    public function bookmarkedBy()
    {
        return $this->belongsToMany(User::class, 'bookmarks');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
