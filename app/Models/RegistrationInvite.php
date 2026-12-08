<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationInvite extends Model
{
    protected $fillable = ['email', 'token_hash', 'expires_at', 'used_at', 'created_by'];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'used_at' => 'datetime'];
    }

    public static function findValid(string $token): ?self
    {
        return self::query()
            ->where('token_hash', hash('sha256', $token))
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();
    }
}
