<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            jurusanSeeder::class,
            kelasSeeder::class,
            guruSeeder::class,
            mapelSeeder::class,
            siswaSeeder::class,
            dudiSeeder::class,
            guruMapelKelasSeeder::class,
            userGuruSeeder::class,
            userSiswaSeeder::class,
            pendaftaranSeeder::class,
        ]);
    }
}
