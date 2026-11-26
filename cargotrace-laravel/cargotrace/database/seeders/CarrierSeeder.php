<?php

namespace Database\Seeders;

use App\Models\Carrier;
use Illuminate\Database\Seeder;

class CarrierSeeder extends Seeder
{
    public function run(): void
    {
        $carriers = [
            ['name' => 'FastShip Ocean Express', 'code' => 'FASTSHIP', 'transport_mode' => 'SEA', 'contact_email' => 'ops@fastship.example'],
            ['name' => 'CargoPro Multi-Modal Logistics', 'code' => 'CARGOPRO', 'transport_mode' => 'MULTI_MODAL', 'contact_email' => 'ops@cargopro.example'],
            ['name' => 'Logistics Partners Highway Haul', 'code' => 'LOGPARTNERS', 'transport_mode' => 'ROAD', 'contact_email' => 'support@logisticspartners.example'],
            ['name' => 'Maersk Line Intercontinental', 'code' => 'MAERSK', 'transport_mode' => 'SEA', 'contact_email' => 'ops@maersk.example'],
            ['name' => 'Evergreen Marine Ocean Ro-Ro', 'code' => 'EVERGREEN', 'transport_mode' => 'SEA', 'contact_email' => 'ops@evergreen.example'],
            ['name' => 'DHL Global Forwarding Air & Road', 'code' => 'DHL', 'transport_mode' => 'AIR', 'contact_email' => 'ops@dhl.example'],
            ['name' => 'Garuda Indonesia Cargo (Air Freight)', 'code' => 'GARUDACARGO', 'transport_mode' => 'AIR', 'contact_email' => 'cargo@garuda-indonesia.example'],
            ['name' => 'FedEx Express Air Logistics', 'code' => 'FEDEX', 'transport_mode' => 'AIR', 'contact_email' => 'air@fedex.example'],
            ['name' => 'Isuzu Giga Automotive Trucking', 'code' => 'ISUZU_TRUCK', 'transport_mode' => 'ROAD', 'contact_email' => 'dispatch@isuzulogistics.example'],
        ];

        foreach ($carriers as $carrier) {
            Carrier::updateOrCreate(['code' => $carrier['code']], $carrier);
        }
    }
}
