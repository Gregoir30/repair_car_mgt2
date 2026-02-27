<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vehicule;
use App\Models\Technicien;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reparation>
 */
class ReparationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vehicule_id' => Vehicule::factory(),
            'technicien_id' => Technicien::factory(),
            'piece_id' => fake()->numberBetween(1, 10),
            'duree_main_oeuvre' => fake()->numberBetween(1, 10),
            'cout_total' => fake()->randomFloat(2, 50, 500),
            'statut' => fake()->randomElement(['en_cours', 'termine', 'en_attente']),
            'objet_reparation' => fake()->sentence,
            'date' => fake()->date(),
        ];
    }
}