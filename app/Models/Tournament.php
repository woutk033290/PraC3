<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournament extends Model
{
    protected $fillable = [
        'name',
        'registration_deadline',
        'is_open',
    ];

    protected $casts = [
        'registration_deadline' => 'date',
        'is_open' => 'boolean',
    ];

    public function dates(): HasMany
    {
        return $this->hasMany(TournamentDate::class);
    }

    public function groups(): HasMany
    {
        return $this->hasMany(TournamentGroup::class);
    }
}
