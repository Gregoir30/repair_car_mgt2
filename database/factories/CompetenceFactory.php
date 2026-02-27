<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Competence>
 */
class CompetenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('COMP-#####'),
            'nom' => fake()->unique()->word,
            'categorie' => fake()->randomElement(['Mécanique', 'Électrique', 'Carrosserie']),
            'description' => fake()->sentence,
            'ordre' => fake()->numberBetween(1, 20),
            'active' => fake()->boolean,
        ];
    }
}