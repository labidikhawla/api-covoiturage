<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Option extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'slug',
    ];

    public function trajets(): BelongsToMany
    {
        return $this->belongsToMany(Trajet::class)->withTimestamps();
    }
}