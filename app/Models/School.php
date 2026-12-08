<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }
}
}
