<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'zip'];

    // A user can have many addresses
    public function addresses(): HasMany {
        return $this->hasMany(Address::class);
    }

    // A user can place many orders
    public function orders(): HasMany {
        return $this->hasMany(Order::class);
    }
}
