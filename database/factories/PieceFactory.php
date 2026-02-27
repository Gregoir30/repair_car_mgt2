<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Piece>
 */
class PieceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->name,
            'reference' => fake()->unique()->bothify('REF-#####-??'),
            'description' => fake()->sentence,
            'quantite' => fake()->numberBetween(0, 100),
            'prix' => fake()->randomFloat(2, 5, 500),
            'categorie' => fake()->randomElement(['autre', 'essence', 'carrosserie', 'moteur', 'transmission']),
            'fournisseur' => fake()->name,
            'stock_min' => fake()->numberBetween(0, 100),
            'localisation' => fake()->address,
            'created_by' => \App\Models\User::factory(),
            'updated_by' => \App\Models\User::factory(),
        ];
    }
}