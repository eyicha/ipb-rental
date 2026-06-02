<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Laravel\Sanctum\Contracts\HasAbilities;

class PersonalAccessToken extends Model implements HasAbilities
{
    protected $connection = 'mongodb';
    
    protected $collection = 'personal_access_tokens';

    protected $guarded = [];

    protected $hidden = [
        'token',
    ];

    protected $casts = [
        'abilities' => 'array',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function tokenable()
    {
        return $this->morphTo('tokenable');
    }

    public function can($ability): bool
    {
        return in_array('*', $this->abilities ?? [])
            || in_array($ability, $this->abilities ?? []);
    }

    public function cant($ability): bool
    {
        return ! $this->can($ability);
    }

    public static function findToken($token)
    {
        // Sanctum tokens are in the format: "{id}|{plaintext_secret}"
        if (!str_contains($token, '|')) {
            // No pipe – treat the whole string as the secret and hash it
            return static::where('token', hash('sha256', $token))->first();
        }

        [$id, $plainTextToken] = explode('|', $token, 2);

        // Find the record by its MongoDB _id
        $instance = static::find($id);

        if ($instance && hash_equals($instance->token, hash('sha256', $plainTextToken))) {
            return $instance;
        }

        return null;
    }
}
