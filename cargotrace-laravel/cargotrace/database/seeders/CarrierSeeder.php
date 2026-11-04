<?php

namespace Database\Seeders;

use App\Models\Carrier;
use Illuminate\Database\Seeder;

class CarrierSeeder extends Seeder
{
    public function run(): void
    {
        $carriers = [
            ['name' => 'FastShip', 'code' => 'FASTSHIP', 'contact_email' => 'ops@fastship.example'],
            ['name' => 'CargoPro', 'code' => 'CARGOPRO', 'contact_email' => 'ops@cargopro.example'],
            ['name' => 'Logistics Partners', 'code' => 'LOGPARTNERS', 'contact_email' => 'support@logisticspartners.example'],
            ['name' => 'Maersk Line', 'code' => 'MAERSK', 'contact_email' => 'ops@maersk.example'],
            ['name' => 'Evergreen Marine', 'code' => 'EVERGREEN', 'contact_email' => 'ops@evergreen.example'],
            ['name' => 'DHL Global Forwarding', 'code' => 'DHL', 'contact_email' => 'ops@dhl.example'],
        ];

        foreach ($carriers as $carrier) {
            Carrier::updateOrCreate(['code' => $carrier['code']], $carrier);
        }
    }
}
