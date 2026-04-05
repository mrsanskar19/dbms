<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = ['user_id', 'zip', 'address_1', 'address_2', 'city', 'dist', 'state', 'country', 'phone'];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}