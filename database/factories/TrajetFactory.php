<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Ville;
use Illuminate\Database\Eloquent\Factories\Factory;

class TrajetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'ville_id' => Ville::factory(),
            'destination' => fake()->randomElement(['Tunis', 'Sfax', 'Sousse', 'Monastir', 'Bizerte', 'Gabès']),
            'date_depart' => fake()->dateTimeBetween('+1 day', '+1 month'),
            'places_disponibles' => fake()->numberBetween(1, 4),
            'prix' => fake()->randomFloat(2, 10, 45),
            'description' => fake()->sentence(),
            'climatisation' => fake()->boolean(),
        ];
    }

    public function disponible(): static
    {
        return $this->state(fn (array $attributes) => [
            'places_disponibles' => fake()->numberBetween(2, 4),
            'date_depart' => fake()->dateTimeBetween('+1 day', '+2 weeks'),
        ]);
    }
}