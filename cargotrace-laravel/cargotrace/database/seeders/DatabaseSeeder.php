<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Synthetic but consistent demo data for Group A (SEA -> Europe route,
     * 12h delay threshold, customs-hold scenario). Safe to run repeatedly
     * against a fresh database: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CarrierSeeder::class,
            LocationSeeder::class,
            ShipmentSeeder::class,
        ]);
    }
}
