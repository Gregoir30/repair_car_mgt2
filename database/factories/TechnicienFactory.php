<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Technicien;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Technicien>
 */
class TechnicienFactory extends Factory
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
            'prenom' => fake()->firstName,
            'email' => fake()->unique()->safeEmail,
            'telephone' => fake()->phoneNumber,
            'specialite' => fake()->randomElement(Technicien::specialites()),
            'experience' => fake()->numberBetween(1, 10),
            'actif' => fake()->boolean,
            'disponible' => fake()->boolean,
            'competences' => fake()->randomElements(Technicien::specialites(), 2),
            'note' => fake()->randomFloat(2, 0, 5),
            'commentaires' => fake()->sentence,
        ];
    }
}