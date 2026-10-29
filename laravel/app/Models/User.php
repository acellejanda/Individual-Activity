<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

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
        ];
    }

    // Return the user's ID for the JWT token
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Additional JWT claims
    public function getJWTCustomClaims()
    {
        return [];
    }
    
    /**
     * The products written by this user.
     * One user can have many products.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

}