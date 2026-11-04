<?php

namespace Database\Factories;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShipmentFactory extends Factory
{
    protected $model = Shipment::class;

    public function definition(): array
    {
        return [
            'shipment_number' => 'CGT-' . now()->format('Y') . '-' . strtoupper($this->faker->bothify('??####')),
            'customer_id' => User::factory()->customer(),
            'carrier_id' => Carrier::factory(),
            'origin_location_id' => Location::factory(),
            'destination_location_id' => Location::factory(),
            'cargo_type' => 'General Cargo',
            'weight_kg' => $this->faker->randomFloat(2, 100, 20000),
            'volume_cbm' => $this->faker->randomFloat(2, 1, 100),
            'expected_departure' => now()->subDays(2),
            'expected_arrival' => now()->addDays(10),
            'current_status' => Shipment::STATUS_CREATED,
            'created_by' => User::factory()->admin(),
        ];
    }
}
