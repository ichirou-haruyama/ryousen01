<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LocationSession extends Model
{
    protected $fillable = [
        'token',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    /**
     * @return HasMany<LocationUser>
     */
    public function users(): HasMany
    {
        return $this->hasMany(LocationUser::class);
    }
}

