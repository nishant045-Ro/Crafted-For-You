<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_CUSTOMER = 'customer';

    public const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'province',
        'city',
        'avatar',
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

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function cart()
    {
        return $this->hasOne(Cart::class)->latestOfMany();
    }

    public function orders()
    {
        return $this->hasMany(Order::class)->latest();
    }

    public function addresses()
    {
        return $this->hasMany(Address::class)->latest();
    }

    public function defaultAddress()
    {
        return $this->hasOne(Address::class)->ofMany(['is_default' => 'max', 'id' => 'max'], function ($query) {
            $query->where('is_default', true);
        });
    }

    public function artisanProfile()
    {
        return $this->hasOne(Artisan::class);
    }
}
