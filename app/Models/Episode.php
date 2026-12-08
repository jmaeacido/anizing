<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    protected $fillable = ['season_id', 'number', 'title', 'synopsis', 'duration_seconds', 'video_path', 'video_provider', 'video_external_id', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function season()
    {
        return $this->belongsTo(Season::class);
    }

    public function progress()
    {
        return $this->hasMany(WatchProgress::class);
    }
}
