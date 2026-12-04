<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Team extends Model
{
    protected $fillable = [
        'school_id',
        'name',
        'players_count',
        'age_category',
        'referee_name',
        'approved',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
