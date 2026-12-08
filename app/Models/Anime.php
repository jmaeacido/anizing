<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anime extends Model
{
    protected $fillable = [
        'source',
        'external_id',
        'title',
        'slug',
        'alternate_title',
        'synopsis',
        'genres',
        'poster_path',
        'backdrop_path',
        'status',
        'subtype',
        'episode_count',
        'release_year',
        'rating',
        'popularity_rank',
        'rating_rank',
        'streaming_links',
        'source_updated_at',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'genres' => 'array',
            'streaming_links' => 'array',
            'source_updated_at' => 'datetime',
            'rating' => 'decimal:2',
            'is_featured' => 'boolean',
        ];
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
