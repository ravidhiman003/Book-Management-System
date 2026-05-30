<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

// JWTSubject interface implement karna zaroori hai JWT ke liye
class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    // Ye fields form se fill ho sakte hain
    protected $fillable = ['name', 'email', 'password'];

    // Ye fields JSON response mein nahi aayenge
    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed', // Password automatically hash hoga
    ];

    // JWT ke liye zaroori - User ka ID return karta hai
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // JWT ke liye zaroori - Extra data token mein dalna ho toh
    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
