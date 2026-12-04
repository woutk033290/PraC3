<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Result extends Model
{
    public function match(): BelongsTo
    {
        return $this->belongsTo(GameMatch::class);
    }

    public function gameMatch(): BelongsTo
{
    return $this->belongsTo(GameMatch::class, 'match_id');
}
}