<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'nom' => fake()->name,
            'prenom' => fake()->firstName,
            'email' => fake()->unique()->safeEmail,
            'telephone' => fake()->phoneNumber,
            'adresse' => fake()->address,
            'actif' => fake()->boolean(90), // 90% chance of being active

        ];
    }
}
