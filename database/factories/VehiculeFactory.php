<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Client;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicule>
 */
class VehiculeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'immatriculation' => fake()->unique()->regexify('[A-Z]{2}-\d{4}-[A-Z]{2}'),
            'marque' => fake()->company(),
            'modele' => fake()->word(),
            'client_id' => Client::factory(),
            'couleur' => fake()->colorName(),
            'annee' => fake()->year(), // Changed from 'année' to 'annee'
            'kilometrage' => fake()->numberBetween(0, 300000),
            'carrosserie' => fake()->randomElement(['Berline', 'SUV', 'Break', 'Coupé']),
            'energie' => fake()->randomElement(['Essence', 'Diesel', 'Électrique']),
            'boite' => fake()->randomElement(['Automatique', 'Manuelle']),
        ];
    }
}