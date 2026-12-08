<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ShipmentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'sarah.johnson@cargotrace.test')->first()
            ?? User::where('email', 'admin@cargotrace.test')->firstOrFail();

        $customers = [
            User::where('email', 'global.industries@example.com')->first(),
            User::where('email', 'tech.solutions@example.com')->first(),
            User::where('email', 'retail.hub@example.com')->first(),
            User::where('email', 'alpha.mfg@example.com')->first(),
            User::where('email', 'omega.retail@example.com')->first(),
        ];
        $customers = array_filter($customers);

        $fastShip = Carrier::where('code', 'FASTSHIP')->firstOrFail();
        $cargoPro = Carrier::where('code', 'CARGOPRO')->firstOrFail();
        $logPartners = Carrier::where('code', 'LOGPARTNERS')->firstOrFail();
        $carriers = [$fastShip, $cargoPro, $logPartners];

        $locations = Location::all();
        if ($locations->isEmpty()) return;

        // Clean out existing shipments to guarantee exact numbers
        DB::statement('DELETE FROM notifications');
        DB::statement('DELETE FROM audit_logs');
        DB::statement('DELETE FROM shipment_exceptions');
        DB::statement('DELETE FROM shipment_items');
        DB::statement('DELETE FROM tracking_events');
        DB::statement('DELETE FROM shipments');

        $now = Carbon::now();
        $year = $now->year;

        // -------------------------------------------------------------
        // TOP 5 RECENT GLOBAL SHIPMENTS
        // -------------------------------------------------------------

        // 1. SHP-[YEAR]-001284 (Tokyo -> Los Angeles | DELAYED: CUSTOMS_HOLD, >12h threshold)
        $s1 = Shipment::create([
            'shipment_number' => 'SHP-' . $year . '-001284',
            'customer_id' => $customers[0]->id,
            'carrier_id' => $fastShip->id,
            'origin_location_id' => Location::where('code', 'JPTYO')->value('id') ?? $locations[0]->id,
            'destination_location_id' => Location::where('code', 'USLAX')->value('id') ?? $locations[1]->id,
            'cargo_type' => 'Industrial Robotics & Precision Machinery',
            'weight_kg' => 14500,
            'volume_cbm' => 52.4,
            'expected_departure' => $now->copy()->subDays(4)->setTime(8, 0),
            'expected_arrival' => $now->copy()->addDays(2)->setTime(17, 0),
            'estimated_arrival' => $now->copy()->addDays(4)->setTime(10, 0),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => true,
            'delay_minutes' => 41 * 60,
            'delay_severity' => 'HIGH',
            'created_by' => $admin->id,
            'created_at' => $now->copy()->subMinutes(5),
            'updated_at' => $now->copy()->subMinutes(5),
        ]);

        // 2. SHP-[YEAR]-00123 (Shanghai -> Rotterdam | IN TRANSIT)
        $s2 = Shipment::create([
            'shipment_number' => 'SHP-' . $year . '-00123',
            'customer_id' => $customers[1]->id,
            'carrier_id' => $cargoPro->id,
            'origin_location_id' => Location::where('code', 'CNSHA')->value('id') ?? $locations[2]->id,
            'destination_location_id' => Location::where('code', 'NLRTM')->value('id') ?? $locations[3]->id,
            'cargo_type' => 'Consumer Electronics & Display Panels',
            'weight_kg' => 6200,
            'volume_cbm' => 28.0,
            'expected_departure' => $now->copy()->subDays(3)->setTime(9, 0),
            'expected_arrival' => $now->copy()->addDays(3)->setTime(14, 0),
            'estimated_arrival' => $now->copy()->addDays(3)->setTime(14, 0),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => false,
            'created_by' => $admin->id,
            'created_at' => $now->copy()->subMinutes(15),
            'updated_at' => $now->copy()->subMinutes(15),
        ]);

        // 3. SHP-[YEAR]-00122 (Singapore -> New York | IN TRANSIT)
        Shipment::create([
            'shipment_number' => 'SHP-' . $year . '-00122',
            'customer_id' => $customers[2]->id,
            'carrier_id' => $logPartners->id,
            'origin_location_id' => Location::where('code', 'SGSIN')->value('id') ?? $locations[4]->id,
            'destination_location_id' => Location::where('code', 'USNYC')->value('id') ?? $locations[5]->id,
            'cargo_type' => 'Semiconductor Wafers & Microchips',
            'weight_kg' => 4300,
            'volume_cbm' => 19.5,
            'expected_departure' => $now->copy()->subDays(4)->setTime(12, 0),
            'expected_arrival' => $now->copy()->addDays(4)->setTime(18, 0),
            'estimated_arrival' => $now->copy()->addDays(4)->setTime(18, 0),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => false,
            'created_by' => $admin->id,
            'created_at' => $now->copy()->subMinutes(30),
            'updated_at' => $now->copy()->subMinutes(30),
        ]);

        // 4. SHP-[YEAR]-001281 (London -> Sydney | IN TRANSIT)
        Shipment::create([
            'shipment_number' => 'SHP-' . $year . '-001281',
            'customer_id' => $customers[3]->id,
            'carrier_id' => $fastShip->id,
            'origin_location_id' => Location::where('code', 'GBLON')->value('id') ?? $locations[6]->id,
            'destination_location_id' => Location::where('code', 'AUSYD')->value('id') ?? $locations[7]->id,
            'cargo_type' => 'Aerospace Structural Components',
            'weight_kg' => 9800,
            'volume_cbm' => 41.2,
            'expected_departure' => $now->copy()->subDays(5)->setTime(7, 0),
            'expected_arrival' => $now->copy()->addDays(5)->setTime(16, 0),
            'estimated_arrival' => $now->copy()->addDays(5)->setTime(16, 0),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => false,
            'created_by' => $admin->id,
            'created_at' => $now->copy()->subMinutes(45),
            'updated_at' => $now->copy()->subMinutes(45),
        ]);

        // 5. SHP-[YEAR]-001280 (Jakarta -> Dubai | IN TRANSIT)
        Shipment::create([
            'shipment_number' => 'SHP-' . $year . '-001280',
            'customer_id' => $customers[4]->id,
            'carrier_id' => $cargoPro->id,
            'origin_location_id' => Location::where('code', 'IDTPP')->value('id') ?? $locations[8]->id,
            'destination_location_id' => Location::where('code', 'AEDXB')->value('id') ?? $locations[9]->id,
            'cargo_type' => 'Retail Merchandising & Textiles',
            'weight_kg' => 3100,
            'volume_cbm' => 14.8,
            'expected_departure' => $now->copy()->subDays(2)->setTime(10, 0),
            'expected_arrival' => $now->copy()->addDays(2)->setTime(12, 0),
            'estimated_arrival' => $now->copy()->addDays(2)->setTime(12, 0),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => false,
            'created_by' => $admin->id,
            'created_at' => $now->copy()->subHours(1),
            'updated_at' => $now->copy()->subHours(1),
        ]);

        // Exception 1 for SHP-[YEAR]-001284 (Primary Exception: CUSTOMS_HOLD, >12h delay threshold)
        ShipmentException::create([
            'shipment_id' => $s1->id,
            'type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'status' => 'OPEN',
            'description' => 'Documentation review hold at regional customs hub (Delay > 12h threshold).',
            'detected_at' => $now->copy()->subHours(18),
            'reported_by' => $admin->id,
        ]);

        // -------------------------------------------------------------
        // SEED THE REMAINING 123 SHIPMENTS (TO REACH EXACTLY 128)
        // -------------------------------------------------------------
        // Target:
        // Total: 128
        // In Transit: 46 (5 created above + 41 more)
        // Delivered: 61
        // Booked: 15
        // Created: 6
        // Delayed: 12 total (1 above + 11 more)
        // Open Exceptions: 9 total (1 above + 8 more)

        $remainingInTransit = 41;
        $remainingDelivered = 61;
        $remainingBooked = 15;
        $remainingCreated = 6;

        $targetDelayedRemaining = 11;
        $targetExceptionsRemaining = 8;

        $cargoTypes = [
            'Consumer Electronics', 'Medical Supplies', 'Automotive Components',
            'Perishable Foodstuffs', 'Precision Instruments', 'Apparel & Footwear',
            'Industrial Heavy Machinery', 'Chemical Reagents', 'Renewable Energy Equipment'
        ];

        $delayedRemainingCount = $targetDelayedRemaining;
        $exceptionsRemainingCount = $targetExceptionsRemaining;

        // Loop 1 to 123
        for ($i = 1; $i <= 123; $i++) {
            // Determine status
            if ($remainingInTransit > 0) {
                $status = Shipment::STATUS_IN_TRANSIT;
                $remainingInTransit--;
            } elseif ($remainingDelivered > 0) {
                $status = Shipment::STATUS_DELIVERED;
                $remainingDelivered--;
            } elseif ($remainingBooked > 0) {
                $status = Shipment::STATUS_BOOKED;
                $remainingBooked--;
            } else {
                $status = Shipment::STATUS_CREATED;
                $remainingCreated--;
            }

            // Determine if delayed
            $isDelayed = false;
            $delayMinutes = 0;
            $severity = null;

            if ($delayedRemainingCount > 0 && ($status === Shipment::STATUS_IN_TRANSIT || $status === Shipment::STATUS_DELIVERED)) {
                $isDelayed = true;
                $delayedRemainingCount--;
                $delayMinutes = rand(8, 36) * 60;
                $severity = $delayMinutes > (12 * 60) ? 'HIGH' : ($delayMinutes > (6 * 60) ? 'MEDIUM' : 'LOW');
            }

            // Distribute carriers
            $carrier = $carriers[$i % count($carriers)];
            $customer = $customers[$i % count($customers)];
            $originLoc = $locations[$i % $locations->count()];
            $destLoc = $locations[($i + 3) % $locations->count()];

            // Realistic relative timestamps based on status
            if ($status === Shipment::STATUS_IN_TRANSIT) {
                $expDep = $now->copy()->subDays(rand(1, 5))->setTime(rand(6, 18), 0);
                $expArr = $now->copy()->addDays(rand(2, 9))->setTime(rand(6, 18), 0);
            } elseif ($status === Shipment::STATUS_DELIVERED) {
                $expDep = $now->copy()->subDays(rand(12, 30))->setTime(rand(6, 18), 0);
                $expArr = $now->copy()->subDays(rand(1, 8))->setTime(rand(6, 18), 0);
            } else {
                $expDep = $now->copy()->addDays(rand(1, 6))->setTime(rand(6, 18), 0);
                $expArr = $expDep->copy()->addDays(rand(4, 12))->setTime(rand(6, 18), 0);
            }
            $estArr = $isDelayed ? $expArr->copy()->addMinutes($delayMinutes) : $expArr->copy();

            $shipmentNumber = 'SHP-' . $year . '-' . str_pad((string)(1000 + $i), 6, '0', STR_PAD_LEFT);

            $shipment = Shipment::create([
                'shipment_number' => $shipmentNumber,
                'customer_id' => $customer->id,
                'carrier_id' => $carrier->id,
                'origin_location_id' => $originLoc->id,
                'destination_location_id' => $destLoc->id,
                'cargo_type' => $cargoTypes[$i % count($cargoTypes)],
                'weight_kg' => rand(1500, 24000),
                'volume_cbm' => rand(10, 85),
                'expected_departure' => $expDep,
                'expected_arrival' => $expArr,
                'estimated_arrival' => $estArr,
                'current_status' => $status,
                'is_delayed' => $isDelayed,
                'delay_minutes' => $delayMinutes,
                'delay_severity' => $severity,
                'created_by' => $admin->id,
                'created_at' => $now->copy()->subHours(2 + $i),
                'updated_at' => $now->copy()->subHours(2 + $i),
            ]);

            // Add exception if quota remains
            if ($exceptionsRemainingCount > 0 && ($isDelayed || $status === Shipment::STATUS_IN_TRANSIT)) {
                $exTypes = ['WEATHER_DELAY', 'PORT_CONGESTION', 'DOCUMENTATION_ISSUE', 'CUSTOMS_HOLD'];
                ShipmentException::create([
                    'shipment_id' => $shipment->id,
                    'type' => $exTypes[$exceptionsRemainingCount % count($exTypes)],
                    'severity' => $severity ?? 'MEDIUM',
                    'status' => 'OPEN',
                    'description' => 'Active operational notification flagged by tracking hub.',
                    'detected_at' => $now->copy()->subHours(rand(4, 36)),
                    'reported_by' => $admin->id,
                ]);
                $exceptionsRemainingCount--;
            }
        }

        // -------------------------------------------------------------
        // IN-APP NOTIFICATIONS (Demo alerts for all admin & operator accounts)
        // -------------------------------------------------------------
        $staffUsers = User::whereIn('role', ['admin', 'operator'])->get();
        foreach ($staffUsers as $staff) {
            Notification::create([
                'user_id' => $staff->id,
                'type' => 'EXCEPTION_OPENED',
                'title' => 'Kendala Bea Cukai (Customs Hold)',
                'message' => 'Pengiriman SHP-' . $year . '-001284 tertahan pemeriksaan bea cukai di Port of Los Angeles. Perkiraan keterlambatan melebihi 12 jam.',
                'is_read' => false,
                'related_type' => Shipment::class,
                'related_id' => $s1->id,
                'created_at' => $now->copy()->subMinutes(14),
                'updated_at' => $now->copy()->subMinutes(14),
            ]);

            Notification::create([
                'user_id' => $staff->id,
                'type' => 'DELAY_WARNING',
                'title' => 'Peringatan Keterlambatan Tinggi',
                'message' => 'Estimasi tiba pengiriman SHP-' . $year . '-001284 mundur 15 jam akibat antrean pemeriksaan bea cukai.',
                'is_read' => false,
                'related_type' => Shipment::class,
                'related_id' => $s1->id,
                'created_at' => $now->copy()->subHours(2),
                'updated_at' => $now->copy()->subHours(2),
            ]);

            Notification::create([
                'user_id' => $staff->id,
                'type' => 'DELIVERY_COMPLETED',
                'title' => 'Pengiriman Selesai',
                'message' => 'Pengiriman SHP-' . $year . '-001285 telah tiba dengan aman dan selesai bongkar muat di Port of Rotterdam (NLRTM).',
                'is_read' => false,
                'related_type' => Shipment::class,
                'related_id' => $s2->id,
                'created_at' => $now->copy()->subHours(5),
                'updated_at' => $now->copy()->subHours(5),
            ]);

            Notification::create([
                'user_id' => $staff->id,
                'type' => 'WEATHER_WARNING',
                'title' => 'Info Cuaca Jalur Pelayaran',
                'message' => 'Gelombang laut meningkat di sekitar Selat Inggris. Pantau kapal dengan jadwal kedatangan terdekat.',
                'is_read' => true,
                'created_at' => $now->copy()->subHours(12),
                'updated_at' => $now->copy()->subHours(12),
            ]);
        }

        // -------------------------------------------------------------
        // AUDIT LOGS (Compliance activity trail)
        // -------------------------------------------------------------
        $auditSamples = [
            [
                'action' => 'STATUS_CHANGE',
                'entity_type' => 'Shipment',
                'entity_id' => $s1->id,
                'description' => 'Status changed from PICKED_UP to IN_TRANSIT by Port Dispatcher.',
                'old_values' => ['current_status' => 'PICKED_UP'],
                'new_values' => ['current_status' => 'IN_TRANSIT'],
                'ip_address' => '192.168.1.104',
                'created_at' => $now->copy()->subHours(8),
            ],
            [
                'action' => 'CREATE',
                'entity_type' => 'ShipmentException',
                'entity_id' => 1,
                'description' => 'Reported CUSTOMS_HOLD exception with HIGH severity for shipment SHP-' . $year . '-001284.',
                'old_values' => null,
                'new_values' => ['type' => 'CUSTOMS_HOLD', 'severity' => 'HIGH', 'status' => 'OPEN'],
                'ip_address' => '192.168.1.104',
                'created_at' => $now->copy()->subHours(4),
            ],
            [
                'action' => 'CREATE',
                'entity_type' => 'TrackingEvent',
                'entity_id' => 1,
                'description' => 'Recorded ocean lane waypoint tracking event near coordinates (24.5000, -170.2000).',
                'old_values' => null,
                'new_values' => ['status' => 'IN_TRANSIT', 'latitude' => 24.5, 'longitude' => -170.2],
                'ip_address' => '10.0.4.15',
                'created_at' => $now->copy()->subHours(3),
            ],
            [
                'action' => 'STATUS_CHANGE',
                'entity_type' => 'Shipment',
                'entity_id' => $s2->id,
                'description' => 'Shipment marked as DELIVERED after terminal container discharge at Rotterdam.',
                'old_values' => ['current_status' => 'IN_TRANSIT'],
                'new_values' => ['current_status' => 'DELIVERED'],
                'ip_address' => '192.168.1.104',
                'created_at' => $now->copy()->subHours(5),
            ],
            [
                'action' => 'CREATE',
                'entity_type' => 'Shipment',
                'entity_id' => $s1->id,
                'description' => 'Created shipment SHP-' . $year . '-001284 (Tokyo to Los Angeles) for Global Industries Ltd.',
                'old_values' => null,
                'new_values' => ['shipment_number' => 'SHP-' . $year . '-001284', 'cargo_type' => 'Industrial Robotics'],
                'ip_address' => '192.168.1.104',
                'created_at' => $now->copy()->subDays(2),
            ],
            [
                'action' => 'UPDATE',
                'entity_type' => 'Shipment',
                'entity_id' => $s1->id,
                'description' => 'Updated delay flag and recalculation: delay_minutes=900, severity=HIGH (threshold=12h).',
                'old_values' => ['is_delayed' => false, 'delay_minutes' => 0],
                'new_values' => ['is_delayed' => true, 'delay_minutes' => 900, 'delay_severity' => 'HIGH'],
                'ip_address' => '127.0.0.1',
                'created_at' => $now->copy()->subHours(2),
            ],
        ];

        foreach ($auditSamples as $audit) {
            AuditLog::create([
                'user_id' => $admin->id,
                'action' => $audit['action'],
                'entity_type' => $audit['entity_type'],
                'entity_id' => $audit['entity_id'],
                'description' => $audit['description'],
                'old_values' => $audit['old_values'],
                'new_values' => $audit['new_values'],
                'ip_address' => $audit['ip_address'],
                'created_at' => $audit['created_at'],
                'updated_at' => $audit['created_at'],
            ]);
        }

        // -------------------------------------------------------------
        // TRACKING EVENTS & SHIPMENT ITEMS (Chronological timeline & manifests)
        // -------------------------------------------------------------
        $operator = User::where('role', 'operator')->first() ?? $admin;
        $allShipments = Shipment::with(['origin', 'destination', 'exceptions'])->get();
        foreach ($allShipments as $shp) {
            ShipmentItem::create([
                'shipment_id' => $shp->id,
                'item_name' => $shp->cargo_type,
                'quantity' => rand(2, 24),
                'weight_kg' => $shp->weight_kg,
                'description' => 'Standard containerized cargo manifest item.',
            ]);

            $t0 = $shp->expected_departure ? $shp->expected_departure->copy()->subHours(12) : $now->copy()->subDays(5);
            TrackingEvent::create([
                'shipment_id' => $shp->id,
                'status' => Shipment::STATUS_CREATED,
                'event_time' => $t0,
                'location_id' => $shp->origin_location_id,
                'latitude' => $shp->origin?->latitude,
                'longitude' => $shp->origin?->longitude,
                'description' => 'Shipment order registered at ' . ($shp->origin?->name ?? 'Origin Hub') . '.',
                'is_exception' => false,
                'created_by' => $operator->id,
            ]);

            if (in_array($shp->current_status, [Shipment::STATUS_BOOKED, Shipment::STATUS_PICKED_UP, Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_DELIVERED], true)) {
                TrackingEvent::create([
                    'shipment_id' => $shp->id,
                    'status' => Shipment::STATUS_BOOKED,
                    'event_time' => $t0->copy()->addHours(4),
                    'location_id' => $shp->origin_location_id,
                    'latitude' => $shp->origin?->latitude,
                    'longitude' => $shp->origin?->longitude,
                    'description' => 'Carrier space confirmed & manifest cleared for departure.',
                    'is_exception' => false,
                    'created_by' => $operator->id,
                ]);
            }

            if (in_array($shp->current_status, [Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_DELIVERED], true)) {
                $depTime = $shp->expected_departure ? $shp->expected_departure->copy() : $t0->copy()->addHours(12);
                TrackingEvent::create([
                    'shipment_id' => $shp->id,
                    'status' => Shipment::STATUS_PICKED_UP,
                    'event_time' => $depTime->copy()->subHours(2),
                    'location_id' => $shp->origin_location_id,
                    'latitude' => $shp->origin?->latitude,
                    'longitude' => $shp->origin?->longitude,
                    'description' => 'Cargo picked up and loaded at ' . ($shp->origin?->city ?? 'Origin') . '.',
                    'is_exception' => false,
                    'created_by' => $operator->id,
                ]);

                $midLat = ($shp->origin && $shp->destination) ? (((float) $shp->origin->latitude + (float) $shp->destination->latitude) / 2.0) : null;
                $midLng = ($shp->origin && $shp->destination) ? (((float) $shp->origin->longitude + (float) $shp->destination->longitude) / 2.0) : null;
                TrackingEvent::create([
                    'shipment_id' => $shp->id,
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'event_time' => $depTime->copy()->addHours(18),
                    'location_id' => null,
                    'latitude' => $midLat,
                    'longitude' => $midLng,
                    'description' => 'En route along active ' . ($shp->transport_mode ?? 'SEA') . ' corridor toward ' . ($shp->destination?->city ?? 'Destination') . '.',
                    'is_exception' => false,
                    'created_by' => $operator->id,
                ]);

                if ($shp->is_delayed || $shp->exceptions->isNotEmpty()) {
                    $ex = $shp->exceptions->first();
                    TrackingEvent::create([
                        'shipment_id' => $shp->id,
                        'status' => Shipment::STATUS_IN_TRANSIT,
                        'event_time' => $depTime->copy()->addHours(30),
                        'location_id' => null,
                        'latitude' => $midLat !== null ? ($midLat + 0.35) : null,
                        'longitude' => $midLng !== null ? ($midLng + 0.45) : null,
                        'description' => $ex ? ('Disruption alert (' . $ex->type . '): ' . $ex->description) : 'Schedule delay detected; ETA recalculated.',
                        'is_exception' => true,
                        'created_by' => $operator->id,
                    ]);
                }
            }

            if ($shp->current_status === Shipment::STATUS_DELIVERED) {
                $arrTime = $shp->estimated_arrival ? $shp->estimated_arrival->copy() : ($shp->expected_arrival ? $shp->expected_arrival->copy() : $now->copy()->subDays(1));
                TrackingEvent::create([
                    'shipment_id' => $shp->id,
                    'status' => Shipment::STATUS_DELIVERED,
                    'event_time' => $arrTime,
                    'location_id' => $shp->destination_location_id,
                    'latitude' => $shp->destination?->latitude,
                    'longitude' => $shp->destination?->longitude,
                    'description' => 'Delivered and discharged at ' . ($shp->destination?->name ?? 'Destination Hub') . '.',
                    'is_exception' => false,
                    'created_by' => $operator->id,
                ]);
            }
        }
    }
}
