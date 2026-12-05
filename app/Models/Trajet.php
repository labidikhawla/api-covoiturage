<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Trajet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ville_id',
        'destination',
        'date_depart',
        'places_disponibles',
        'prix',
        'description',
        'climatisation',
    ];

    protected function casts(): array
    {
        return [
            'date_depart' => 'datetime',
            'places_disponibles' => 'integer',
            'prix' => 'decimal:2',
            'climatisation' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ville(): BelongsTo
    {
        return $this->belongsTo(Ville::class);
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class)->withTimestamps();
    }
}