<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            // Asia & Pacific
            ['name' => 'Tanjung Priok Port', 'code' => 'IDTPP', 'city' => 'Jakarta', 'country' => 'Indonesia', 'latitude' => -6.1045, 'longitude' => 106.8800, 'type' => 'port'],
            ['name' => 'Port of Singapore Hub', 'code' => 'SGSIN', 'city' => 'Singapore', 'country' => 'Singapore', 'latitude' => 1.2644, 'longitude' => 103.8200, 'type' => 'port'],
            ['name' => 'Port of Shanghai', 'code' => 'CNSHA', 'city' => 'Shanghai', 'country' => 'China', 'latitude' => 31.2304, 'longitude' => 121.4737, 'type' => 'port'],
            ['name' => 'Port of Tokyo Gateway', 'code' => 'JPTYO', 'city' => 'Tokyo', 'country' => 'Japan', 'latitude' => 35.6197, 'longitude' => 139.7788, 'type' => 'port'],
            ['name' => 'Hong Kong International Terminal', 'code' => 'HKHKG', 'city' => 'Hong Kong', 'country' => 'Hong Kong', 'latitude' => 22.3193, 'longitude' => 114.1694, 'type' => 'port'],
            ['name' => 'Jawaharlal Nehru Port', 'code' => 'INBOM', 'city' => 'Mumbai', 'country' => 'India', 'latitude' => 18.9498, 'longitude' => 72.9511, 'type' => 'port'],

            // Middle East & Africa
            ['name' => 'Jebel Ali Port Terminal', 'code' => 'AEDXB', 'city' => 'Dubai', 'country' => 'United Arab Emirates', 'latitude' => 25.0113, 'longitude' => 55.0612, 'type' => 'port'],
            ['name' => 'Port of Cape Town', 'code' => 'ZACPT', 'city' => 'Cape Town', 'country' => 'South Africa', 'latitude' => -33.9188, 'longitude' => 18.4233, 'type' => 'port'],
            ['name' => 'Suez Canal / Port Said', 'code' => 'EGALY', 'city' => 'Port Said', 'country' => 'Egypt', 'latitude' => 31.2653, 'longitude' => 32.3019, 'type' => 'port'],

            // Europe
            ['name' => 'Port of Rotterdam Main Hub', 'code' => 'NLRTM', 'city' => 'Rotterdam', 'country' => 'Netherlands', 'latitude' => 51.9496, 'longitude' => 4.1428, 'type' => 'port'],
            ['name' => 'Port of Hamburg Terminal', 'code' => 'DEHAM', 'city' => 'Hamburg', 'country' => 'Germany', 'latitude' => 53.5459, 'longitude' => 9.9681, 'type' => 'port'],
            ['name' => 'Port of London / Felixstowe', 'code' => 'GBLON', 'city' => 'London', 'country' => 'United Kingdom', 'latitude' => 51.9567, 'longitude' => 1.3060, 'type' => 'port'],
            ['name' => 'Port of Antwerp Gateway', 'code' => 'BEANR', 'city' => 'Antwerp', 'country' => 'Belgium', 'latitude' => 51.2721, 'longitude' => 4.3858, 'type' => 'port'],

            // North America
            ['name' => 'Port of Los Angeles / Long Beach', 'code' => 'USLAX', 'city' => 'Los Angeles, CA', 'country' => 'United States', 'latitude' => 33.7432, 'longitude' => -118.2673, 'type' => 'port'],
            ['name' => 'Port of New York & New Jersey', 'code' => 'USNYC', 'city' => 'New York, NY', 'country' => 'United States', 'latitude' => 40.6722, 'longitude' => -74.1287, 'type' => 'port'],
            ['name' => 'Chicago Intermodal Logistics Hub', 'code' => 'USCHI', 'city' => 'Chicago, IL', 'country' => 'United States', 'latitude' => 41.8781, 'longitude' => -87.6298, 'type' => 'warehouse'],
            ['name' => 'Panama Canal Gateway', 'code' => 'PAPTY', 'city' => 'Panama City', 'country' => 'Panama', 'latitude' => 8.9536, 'longitude' => -79.5665, 'type' => 'port'],

            // South America
            ['name' => 'Port of Santos Logistics', 'code' => 'BRSSZ', 'city' => 'Santos, SP', 'country' => 'Brazil', 'latitude' => -23.9675, 'longitude' => -46.3311, 'type' => 'port'],
            ['name' => 'Port of Buenos Aires', 'code' => 'ARBUE', 'city' => 'Buenos Aires', 'country' => 'Argentina', 'latitude' => -34.5875, 'longitude' => -58.3712, 'type' => 'port'],

            // Oceania
            ['name' => 'Port Botany Sydney Terminal', 'code' => 'AUSYD', 'city' => 'Sydney', 'country' => 'Australia', 'latitude' => -33.9744, 'longitude' => 151.2173, 'type' => 'port'],
            ['name' => 'Port of Melbourne Hub', 'code' => 'AUMEL', 'city' => 'Melbourne', 'country' => 'Australia', 'latitude' => -37.8283, 'longitude' => 144.9126, 'type' => 'port'],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(['code' => $location['code']], $location);
        }
    }
}
