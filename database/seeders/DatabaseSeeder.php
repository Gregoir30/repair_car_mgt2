<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        $this->call([
            CompetenceSeeder::class,
            VehiculeSeeder::class,
            TechnicienSeeder::class,
            PieceSeeder::class,
            UserSeeder::class,
            ClientSeeder::class,
            ReparationSeeder::class,
        ]);
    }
}