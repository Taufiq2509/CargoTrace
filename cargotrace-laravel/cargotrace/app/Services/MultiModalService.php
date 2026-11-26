<?php

namespace App\Services;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use Illuminate\Support\Facades\DB;

class MultiModalService
{
    /**
     * Strategic International Logistics Hubs (Airports, Industrial Tech Hubs, Seaports).
     */
    public const MULTI_MODAL_HUBS = [
        // International Air Cargo Hubs
        [
            'code' => 'CGK-AIR',
            'name' => 'Soekarno-Hatta Cargo Terminal (CGK)',
            'city' => 'Tangerang / Jakarta',
            'country' => 'Indonesia',
            'continent' => 'Asia',
            'latitude' => -6.1275,
            'longitude' => 106.6537,
            'type' => 'airport',
            'mode' => 'AIR',
            'capabilities' => ['Cold Chain', 'Dangerous Goods Cat 9', 'Express Customs', 'High-Value Security'],
        ],
        [
            'code' => 'HND-AIR',
            'name' => 'Tokyo Haneda Air Cargo Center (HND)',
            'city' => 'Tokyo',
            'country' => 'Japan',
            'continent' => 'Asia',
            'latitude' => 35.5494,
            'longitude' => 139.7798,
            'type' => 'airport',
            'mode' => 'AIR',
            'capabilities' => ['Semiconductor Clean-Air Hub', 'LiDAR Sensitive Cargo', 'JIT Precision Express'],
        ],
        [
            'code' => 'ICN-AIR',
            'name' => 'Incheon International Air Logistics Center (ICN)',
            'city' => 'Incheon / Seoul',
            'country' => 'South Korea',
            'continent' => 'Asia',
            'latitude' => 37.4602,
            'longitude' => 126.4407,
            'type' => 'airport',
            'mode' => 'AIR',
            'capabilities' => ['Memory & Microchip Express', 'EV Battery Air Certified', '24/7 Automated Transit'],
        ],
        [
            'code' => 'FRA-AIR',
            'name' => 'Frankfurt CargoCity (FRA)',
            'city' => 'Frankfurt',
            'country' => 'Germany',
            'continent' => 'Europe',
            'latitude' => 50.0379,
            'longitude' => 8.5622,
            'type' => 'airport',
            'mode' => 'AIR',
            'capabilities' => ['Automotive Spares Hub', 'Perishable & Hazmat', 'High-Speed Rail Link'],
        ],
        [
            'code' => 'LAX-AIR',
            'name' => 'Los Angeles World Cargo Hub (LAX)',
            'city' => 'Los Angeles',
            'country' => 'United States',
            'continent' => 'North America',
            'latitude' => 33.9416,
            'longitude' => -118.4085,
            'type' => 'airport',
            'mode' => 'AIR',
            'capabilities' => ['Silicon Beach Express', 'Trans-Pacific Air Corridor', 'Bonded CFS Facility'],
        ],
        [
            'code' => 'SIN-AIR',
            'name' => 'Singapore Changi Airfreight Centre (SIN)',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'continent' => 'Asia',
            'latitude' => 1.3644,
            'longitude' => 103.9915,
            'type' => 'airport',
            'mode' => 'AIR',
            'capabilities' => ['Free Trade Zone', 'Pharma & Electronics Hub', 'Robotic Sorting'],
        ],

        // Automotive & Electronics Industrial Manufacturing Depots (Road/Rail)
        [
            'code' => 'IDCKR-IND',
            'name' => 'Cikarang-Karawang Industrial Automotive Corridor (KIIC/GIIC)',
            'city' => 'Karawang / Cikarang',
            'country' => 'Indonesia',
            'continent' => 'Asia',
            'latitude' => -6.3421,
            'longitude' => 107.2891,
            'type' => 'industrial_hub',
            'mode' => 'ROAD',
            'capabilities' => ['EV Assembly Cluster', 'Engine Stamping Plants', 'Dedicated Highway Freight Concourse'],
        ],
        [
            'code' => 'JPTYO-IND',
            'name' => 'Toyota City Automotive & Robotics District',
            'city' => 'Toyota / Aichi',
            'country' => 'Japan',
            'continent' => 'Asia',
            'latitude' => 35.0848,
            'longitude' => 137.1559,
            'type' => 'industrial_hub',
            'mode' => 'ROAD',
            'capabilities' => ['Just-In-Time (JIT) Hub', 'Powertrain Manufacturing', 'Hybrid & EV Research'],
        ],
        [
            'code' => 'USSV-IND',
            'name' => 'Silicon Valley Advanced Hardware & EV Hub',
            'city' => 'Fremont / San Jose',
            'country' => 'United States',
            'continent' => 'North America',
            'latitude' => 37.5485,
            'longitude' => -121.9886,
            'type' => 'industrial_hub',
            'mode' => 'ROAD',
            'capabilities' => ['Autonomous Drive Systems', 'Semiconductor R&D', 'Gigafactory Concourse'],
        ],
        [
            'code' => 'CNSZ-IND',
            'name' => 'Shenzhen High-Tech Electronics & Battery Valley',
            'city' => 'Shenzhen',
            'country' => 'China',
            'continent' => 'Asia',
            'latitude' => 22.5431,
            'longitude' => 114.0579,
            'type' => 'industrial_hub',
            'mode' => 'ROAD',
            'capabilities' => ['PCB & Microelectronics Mega Cluster', 'Li-Ion Cell Depots', 'Ro-Ro Fleet Dispatch'],
        ],
        [
            'code' => 'DESTG-IND',
            'name' => 'Stuttgart-Sindelfingen Automotive Precision Valley',
            'city' => 'Stuttgart',
            'country' => 'Germany',
            'continent' => 'Europe',
            'latitude' => 48.7093,
            'longitude' => 9.0044,
            'type' => 'industrial_hub',
            'mode' => 'ROAD',
            'capabilities' => ['Luxury Powertrain', 'Chassis Engineering', 'Autobahn Heavy Fleet'],
        ],
    ];

    /**
     * Categories & Handling Guidelines for Automotive Components & Electronics.
     */
    public const CARGO_CATEGORIES = [
        'AUTOMOTIVE' => [
            'key' => 'AUTOMOTIVE',
            'name' => 'Komponen Otomotif & Powertrain',
            'english_name' => 'Automotive & Powertrain Components',
            'icon' => 'truck',
            'color' => 'blue',
            'subcategories' => [
                'Mesin & Powertrain Assembly (Engine Blocks, Gearbox, Axle)',
                'Sistem Sasis & Suspensi (Chassis, Struts, Control Arms)',
                'Sistem Pengereman Hidrolik & ABS Modulator',
                'Body & Stamping Panels Logam Presisi',
            ],
            'primary_mode' => 'SEA',
            'recommended_modes' => ['SEA', 'ROAD', 'MULTI_MODAL'],
            'special_handling' => [
                'Vibration & Shock Dampening (Maks 10G)',
                'Anti-Corrosion VCI Packaging (Vapor Corrosion Inhibitor)',
                'Secured Heavy Lashing & Rigging',
            ],
            'compliance' => ['ISO/TS 16949', 'IATF 16949 Certified', 'JIT Delivery Protocol'],
        ],
        'ELECTRONICS' => [
            'key' => 'ELECTRONICS',
            'name' => 'Komponen Elektronik & Semikonduktor',
            'english_name' => 'Electronics & Semiconductor Hardware',
            'icon' => 'cpu',
            'color' => 'indigo',
            'subcategories' => [
                'Mikrochip, Wafer Silikon & Integrated Circuits (IC)',
                'Electronic Control Unit (ECU) & Body Control Modules',
                'Layar Infotainment Otomotif & OLED Instrument Cluster',
                'Sensor Otomotif & Printed Circuit Boards (PCB)',
            ],
            'primary_mode' => 'AIR',
            'recommended_modes' => ['AIR', 'MULTI_MODAL', 'ROAD'],
            'special_handling' => [
                'Electrostatic Discharge (ESD) Shielding & Grounding',
                'Strict Humidity Control (Kelembaban Relatif < 40%)',
                'Hermetically Sealed Cleanroom Grade Packaging',
                'Real-time Shock & Tilt Data Logging',
            ],
            'compliance' => ['ANSI/ESD S20.20', 'RoHS Compliant', 'AEC-Q100 Automotive Qualification'],
        ],
        'EV_BATTERY' => [
            'key' => 'EV_BATTERY',
            'name' => 'Baterai & Powertrain Kendaraan Listrik (EV)',
            'english_name' => 'EV Battery Packs & High-Voltage Systems',
            'icon' => 'zap',
            'color' => 'amber',
            'subcategories' => [
                'High-Voltage Lithium-Ion Battery Packs (400V - 800V)',
                'Battery Cell Modules & Battery Management System (BMS)',
                'Inverter & DC-DC Power Conversion Units',
                'Motor Traksi Magnet Permanen & Rotor',
            ],
            'primary_mode' => 'SEA',
            'recommended_modes' => ['SEA', 'ROAD', 'MULTI_MODAL'],
            'special_handling' => [
                'Hazmat Class 9: Dangerous Goods (UN3480 / UN3481)',
                'State of Charge (SoC) Regulation: Dibatasi maksimal 30% saat transit',
                'Active Thermal Monitoring: Kontrol Suhu Stabil (15°C - 25°C)',
                'Wadah Tahan Api dengan Sistem Pemadam Aerosol Otomatis',
            ],
            'compliance' => ['UN Manual of Tests and Criteria Part III (38.3)', 'IMDG Code Class 9', 'ICAO/IATA DGR'],
        ],
        'PRECISION_TECH' => [
            'key' => 'PRECISION_TECH',
            'name' => 'Teknologi Presisi, Sensor LiDAR & ADAS',
            'english_name' => 'Precision Tech, LiDAR & Autonomous Hardware',
            'icon' => 'crosshair',
            'color' => 'purple',
            'subcategories' => [
                'Sensor LiDAR & Kamera ADAS Multi-Spektrum Berpresisi Tinggi',
                'Optical Fiber & Radar Gelombang Milimeter (77 GHz)',
                'Kabel Harness Tegangan Tinggi Berlapis Pelindung EMI',
                'Aktuator Robotika & Komponen Micro-Electro-Mechanical (MEMS)',
            ],
            'primary_mode' => 'AIR',
            'recommended_modes' => ['AIR', 'MULTI_MODAL'],
            'special_handling' => [
                'Extreme Shock Barrier (Toleransi benturan maksimal 5G)',
                'Kontrol Suhu dan Tekanan Kabin Teratur',
                'Anti-Magnetic Shielding & GPS Tamper Protection',
            ],
            'compliance' => ['ISO 26262 ASIL-D Functional Safety', 'MIL-STD-810G Environmental Testing'],
        ],
    ];

    /**
     * Get multi-modal logistics overview statistics.
     */
    public function getOverviewStats(): array
    {
        $modeCounts = Shipment::query()
            ->select('transport_mode', DB::raw('count(*) as count'))
            ->groupBy('transport_mode')
            ->pluck('count', 'transport_mode')
            ->toArray();

        $categoryCounts = Shipment::query()
            ->select('cargo_category', DB::raw('count(*) as count'))
            ->whereNotNull('cargo_category')
            ->groupBy('cargo_category')
            ->pluck('count', 'cargo_category')
            ->toArray();

        $activeShipments = Shipment::query()
            ->whereIn('current_status', ['BOOKED', 'DISPATCHED', 'IN_TRANSIT', 'OUT_FOR_DELIVERY'])
            ->count();

        $carrierModes = Carrier::query()
            ->select('transport_mode', DB::raw('count(*) as count'))
            ->groupBy('transport_mode')
            ->pluck('count', 'transport_mode')
            ->toArray();

        return [
            'status' => 'success',
            'theme' => [
                'title' => 'CargoTrace Multi-Modal Logistics Platform',
                'focus' => 'Komponen Otomotif & Elektronik Berteknologi Tinggi',
                'modes_supported' => ['ROAD', 'SEA', 'AIR', 'MULTI_MODAL'],
                'categories_supported' => array_keys(self::CARGO_CATEGORIES),
            ],
            'fleet_breakdown' => [
                'road_trucks' => $modeCounts['ROAD'] ?? 0,
                'ocean_vessels' => $modeCounts['SEA'] ?? 0,
                'air_freighters' => $modeCounts['AIR'] ?? 0,
                'intermodal_combined' => $modeCounts['MULTI_MODAL'] ?? 0,
                'total_shipments' => array_sum($modeCounts),
                'active_shipments' => $activeShipments,
            ],
            'cargo_category_breakdown' => [
                'automotive_powertrain' => $categoryCounts['AUTOMOTIVE'] ?? 0,
                'electronics_semiconductors' => $categoryCounts['ELECTRONICS'] ?? 0,
                'ev_battery_systems' => $categoryCounts['EV_BATTERY'] ?? 0,
                'precision_tech_lidar' => $categoryCounts['PRECISION_TECH'] ?? 0,
            ],
            'carrier_fleet' => [
                'trucking_fleets' => $carrierModes['ROAD'] ?? 0,
                'shipping_lines' => $carrierModes['SEA'] ?? 0,
                'airlines_cargo' => $carrierModes['AIR'] ?? 0,
                'integrated_multimodal' => $carrierModes['MULTI_MODAL'] ?? 0,
            ],
            'mode_performance_metrics' => [
                'AIR' => [
                    'avg_speed_kmh' => 850,
                    'carbon_intensity' => 'High (500g CO2/t-km)',
                    'best_for' => 'Microchips, LiDAR, Sensor ADAS, High-Value JIT Spares',
                    'reliability_rate' => '99.4%',
                ],
                'SEA' => [
                    'avg_speed_kmh' => 35,
                    'carbon_intensity' => 'Low (15g CO2/t-km)',
                    'best_for' => 'Heavy Powertrain, Sasis, EV Battery Packs bulk, Body Shells',
                    'reliability_rate' => '96.2%',
                ],
                'ROAD' => [
                    'avg_speed_kmh' => 70,
                    'carbon_intensity' => 'Moderate (65g CO2/t-km)',
                    'best_for' => 'First/Last Mile Factory Supply, Cross-island Expressway Delivery',
                    'reliability_rate' => '98.1%',
                ],
                'MULTI_MODAL' => [
                    'avg_speed_kmh' => 240,
                    'carbon_intensity' => 'Optimized Intermodal Blend',
                    'best_for' => 'Global End-to-End Factory to Assembly Line',
                    'reliability_rate' => '98.9%',
                ],
            ],
        ];
    }

    /**
     * Get automotive & electronics categories with handling rules.
     */
    public function getCategories(): array
    {
        return [
            'status' => 'success',
            'total_categories' => count(self::CARGO_CATEGORIES),
            'categories' => array_values(self::CARGO_CATEGORIES),
        ];
    }

    /**
     * Get strategic hubs (Airports, Industrial Depots, Seaports).
     */
    public function getHubs(): array
    {
        $portService = app(PortService::class);
        $seaports = array_map(function ($p) {
            return [
                'code' => $p['code'],
                'name' => $p['name'],
                'city' => $p['city'],
                'country' => $p['country'],
                'continent' => $p['continent'],
                'latitude' => $p['latitude'],
                'longitude' => $p['longitude'],
                'type' => 'port',
                'mode' => 'SEA',
                'capabilities' => ['Ro-Ro Automobile Terminal', 'Heavy Lift Container Berth', 'Hazmat Yard'],
            ];
        }, array_slice(PortService::MAJOR_WORLD_PORTS, 0, 15));

        $allHubs = array_merge(self::MULTI_MODAL_HUBS, $seaports);

        return [
            'status' => 'success',
            'total_hubs' => count($allHubs),
            'airports' => array_values(array_filter($allHubs, fn($h) => $h['type'] === 'airport')),
            'industrial_hubs' => array_values(array_filter($allHubs, fn($h) => $h['type'] === 'industrial_hub')),
            'seaports' => array_values(array_filter($allHubs, fn($h) => $h['type'] === 'port')),
            'all' => $allHubs,
        ];
    }

    /**
     * Get active strategic multi-modal logistics corridors.
     */
    public function getMultiModalRoutes(): array
    {
        return [
            'status' => 'success',
            'routes' => [
                [
                    'route_id' => 'CORRIDOR-APAC-01',
                    'name' => 'Asia-Pacific Semiconductor & EV Supply Line',
                    'origin' => 'Shenzhen Electronics Valley (CN)',
                    'via' => 'Tokyo Haneda (HND) & Port of Singapore (SGSIN)',
                    'destination' => 'Cikarang-Karawang Industrial Automotive Corridor (ID)',
                    'distance_km' => 4820,
                    'modes' => ['ROAD', 'AIR', 'SEA', 'ROAD'],
                    'primary_cargo' => ['ELECTRONICS', 'EV_BATTERY'],
                    'legs' => [
                        [
                            'leg' => 1,
                            'mode' => 'ROAD',
                            'from' => 'Shenzhen Electronics Hub',
                            'to' => 'Shenzhen Baoan Cargo Airport',
                            'est_time' => '3 hours',
                            'carrier_type' => 'Armored ESD Safe Truck',
                        ],
                        [
                            'leg' => 2,
                            'mode' => 'AIR',
                            'from' => 'Shenzhen Airport (SZX)',
                            'to' => 'Jakarta Soekarno-Hatta (CGK)',
                            'est_time' => '5.5 hours',
                            'carrier_type' => 'Boeing 777F Air Cargo',
                        ],
                        [
                            'leg' => 3,
                            'mode' => 'ROAD',
                            'from' => 'CGK Airport Cargo Area',
                            'to' => 'Cikarang Industrial Park (KIIC)',
                            'est_time' => '2.5 hours',
                            'carrier_type' => 'Express Logistics Feeder Truck',
                        ],
                    ],
                ],
                [
                    'route_id' => 'CORRIDOR-TR-PAC-02',
                    'name' => 'Trans-Pacific EV Battery & Powertrain Stream',
                    'origin' => 'Toyota City Automotive Hub (JP)',
                    'via' => 'Port of Yokohama (JPYOK) -> Port of Los Angeles (USLAX)',
                    'destination' => 'Silicon Valley Gigafactory (Fremont, US)',
                    'distance_km' => 9150,
                    'modes' => ['ROAD', 'SEA', 'ROAD'],
                    'primary_cargo' => ['AUTOMOTIVE', 'EV_BATTERY'],
                    'legs' => [
                        [
                            'leg' => 1,
                            'mode' => 'ROAD',
                            'from' => 'Toyota City Assembly Plant',
                            'to' => 'Port of Yokohama Ro-Ro Berth',
                            'est_time' => '4 hours',
                            'carrier_type' => 'Multi-Axle Heavy Carrier',
                        ],
                        [
                            'leg' => 2,
                            'mode' => 'SEA',
                            'from' => 'Port of Yokohama (JPYOK)',
                            'to' => 'Port of Los Angeles (USLAX)',
                            'est_time' => '11 days',
                            'carrier_type' => 'Pure Car and Truck Carrier (PCTC) / Containership',
                        ],
                        [
                            'leg' => 3,
                            'mode' => 'ROAD',
                            'from' => 'Port of Los Angeles',
                            'to' => 'Fremont EV Gigafactory Depot',
                            'est_time' => '6 hours',
                            'carrier_type' => 'Class 8 Clean Diesel Highway Hauler',
                        ],
                    ],
                ],
                [
                    'route_id' => 'CORRIDOR-EUR-ID-03',
                    'name' => 'Europe-Indonesia Precision ADAS & LiDAR Express',
                    'origin' => 'Stuttgart Precision Cluster (DE)',
                    'via' => 'Frankfurt CargoCity (FRA) -> Soekarno-Hatta (CGK)',
                    'destination' => 'Karawang Autonomous Vehicle R&D Facility (ID)',
                    'distance_km' => 11450,
                    'modes' => ['ROAD', 'AIR', 'ROAD'],
                    'primary_cargo' => ['PRECISION_TECH', 'ELECTRONICS'],
                    'legs' => [
                        [
                            'leg' => 1,
                            'mode' => 'ROAD',
                            'from' => 'Stuttgart Sindelfingen Facility',
                            'to' => 'Frankfurt CargoCity',
                            'est_time' => '2.5 hours',
                            'carrier_type' => 'Climate-Controlled Shock-Damped Van',
                        ],
                        [
                            'leg' => 2,
                            'mode' => 'AIR',
                            'from' => 'Frankfurt (FRA)',
                            'to' => 'Jakarta (CGK)',
                            'est_time' => '14 hours (Direct/Transit)',
                            'carrier_type' => 'Intercontinental Air Freighter',
                        ],
                        [
                            'leg' => 3,
                            'mode' => 'ROAD',
                            'from' => 'CGK Customs Warehouse',
                            'to' => 'Karawang R&D Facility',
                            'est_time' => '3 hours',
                            'carrier_type' => 'Dedicated JIT Security Courier',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Simulate and optimize a multi-modal route for automotive & electronics cargo.
     */
    public function simulateRoute(
        string $originCode,
        string $destinationCode,
        string $cargoCategory,
        float $weightKg,
        string $urgency = 'STANDARD'
    ): array {
        $category = self::CARGO_CATEGORIES[strtoupper($cargoCategory)] ?? self::CARGO_CATEGORIES['AUTOMOTIVE'];

        // Determine optimal main mode based on urgency and category
        if ($urgency === 'EXPRESS' || $category['key'] === 'PRECISION_TECH') {
            $mainMode = 'AIR';
            $speedKmh = 800;
            $transitHours = 18 + ($weightKg > 500 ? 6 : 0);
            $costPerKg = 6.5;
            $carbonFactor = 0.52; // kg CO2 / kg
        } elseif ($category['key'] === 'EV_BATTERY') {
            // EV batteries are heavy and require strict hazmat handling, typically sea + road
            $mainMode = ($urgency === 'EXPRESS') ? 'AIR' : 'SEA';
            $speedKmh = $mainMode === 'AIR' ? 750 : 38;
            $transitHours = $mainMode === 'AIR' ? 36 : 240; // 10 days by sea
            $costPerKg = $mainMode === 'AIR' ? 9.8 : 1.4; // Hazmat surcharge
            $carbonFactor = $mainMode === 'AIR' ? 0.65 : 0.04;
        } elseif ($category['key'] === 'ELECTRONICS') {
            $mainMode = ($urgency === 'ECONOMY') ? 'SEA' : 'AIR';
            $speedKmh = $mainMode === 'AIR' ? 820 : 40;
            $transitHours = $mainMode === 'AIR' ? 24 : 192;
            $costPerKg = $mainMode === 'AIR' ? 5.8 : 0.95;
            $carbonFactor = $mainMode === 'AIR' ? 0.48 : 0.03;
        } else { // AUTOMOTIVE
            $mainMode = ($urgency === 'EXPRESS') ? 'AIR' : 'SEA';
            $speedKmh = $mainMode === 'AIR' ? 800 : 35;
            $transitHours = $mainMode === 'AIR' ? 28 : 288; // 12 days by sea
            $costPerKg = $mainMode === 'AIR' ? 4.9 : 0.75;
            $carbonFactor = $mainMode === 'AIR' ? 0.45 : 0.025;
        }

        $baseFreightCost = max(150.0, round($weightKg * $costPerKg, 2));
        $firstMileCost = 120.0;
        $lastMileCost = 140.0;
        $totalEstimatedCost = $baseFreightCost + $firstMileCost + $lastMileCost;
        $totalCarbonKg = round($weightKg * $carbonFactor, 2);

        return [
            'status' => 'success',
            'request' => [
                'origin' => $originCode,
                'destination' => $destinationCode,
                'cargo_category' => $category['key'],
                'category_name' => $category['name'],
                'weight_kg' => $weightKg,
                'urgency' => strtoupper($urgency),
            ],
            'recommendation' => [
                'primary_mode' => $mainMode,
                'transport_strategy' => 'MULTI_MODAL',
                'estimated_transit_hours' => $transitHours,
                'estimated_transit_days' => round($transitHours / 24, 1),
                'estimated_cost_usd' => $totalEstimatedCost,
                'estimated_carbon_kg_co2' => $totalCarbonKg,
            ],
            'multimodal_breakdown' => [
                'leg_1_first_mile' => [
                    'mode' => 'ROAD',
                    'action' => 'JIT Pickup from supplier factory & transport to dispatch hub',
                    'estimated_hours' => 3.5,
                    'cost_usd' => $firstMileCost,
                    'vehicle' => 'Highway Logistic Box Truck (Shock-damped)',
                ],
                'leg_2_long_haul' => [
                    'mode' => $mainMode,
                    'action' => "Main international transit via {$mainMode} cargo corridor",
                    'estimated_hours' => $transitHours - 7.0,
                    'cost_usd' => $baseFreightCost,
                    'vehicle' => $mainMode === 'AIR' ? 'Boeing 777F / Airbus A330-200F' : 'Container Carrier / Ro-Ro Vessel',
                ],
                'leg_3_last_mile' => [
                    'mode' => 'ROAD',
                    'action' => 'Customs clearance & direct expressway delivery to assembly plant',
                    'estimated_hours' => 3.5,
                    'cost_usd' => $lastMileCost,
                    'vehicle' => 'Dedicated Factory Direct Delivery Truck',
                ],
            ],
            'handling_protocols' => $category['special_handling'],
            'certifications_required' => $category['compliance'],
        ];
    }
}
