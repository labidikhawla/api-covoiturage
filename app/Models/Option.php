<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Option extends Model
{
    protected $fillable = [
        'nom',
    ];

    public function trajets(): BelongsToMany
    {
        return $this->belongsToMany(Trajet::class);
    }
}