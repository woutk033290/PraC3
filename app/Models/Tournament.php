<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournament extends Model
{
    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    public function pools(): HasMany
    {
        return $this->hasMany(Pool::class);
    }
}