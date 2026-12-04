<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Field extends Model
{
    public function matches(): HasMany
    {
        return $this->hasMany(GameMatch::class);
    }
}