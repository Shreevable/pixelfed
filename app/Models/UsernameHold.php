<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsernameHold extends Model
{
    protected $guarded = [];

    public static function hashEmail(string $email): string
    {
        return hash_hmac('sha256', strtolower(trim($email)), config('app.key'));
    }

    public static function isHeldForOtherEmail(string $username, string $email): bool
    {
        $hold = self::where('username', $username)->first();

        if (! $hold) {
            return false;
        }

        return $hold->email_hash !== self::hashEmail($email);
    }
}
