<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ville>
 */
class VilleFactory extends Factory
{
    public function definition(): array
    {
        $nom = fake()->unique()->city();

        return [
            'nom' => $nom,
            'slug' => Str::slug($nom) . '-' . fake()->unique()->numberBetween(1, 9999),
            'gouvernorat' => fake()->state(),
        ];
    }
}