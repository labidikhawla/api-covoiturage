<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ville extends Model
{
    protected $fillable = [
        'nom',
        'gouvernorat',
    ];

    public function trajets(): HasMany
    {
        return $this->hasMany(Trajet::class);
    }
}