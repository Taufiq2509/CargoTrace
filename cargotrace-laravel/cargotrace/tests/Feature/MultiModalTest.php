<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_multimodal_overview(): void
    {
        $response = $this->getJson('/api/multimodal/overview');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'theme' => [
                    'title',
                    'focus',
                    'modes_supported',
                    'categories_supported',
                ],
                'fleet_breakdown' => [
                    'road_trucks',
                    'ocean_vessels',
                    'air_freighters',
                    'intermodal_combined',
                    'total_shipments',
                ],
                'cargo_category_breakdown',
                'carrier_fleet',
                'mode_performance_metrics' => [
                    'AIR',
                    'SEA',
                    'ROAD',
                    'MULTI_MODAL',
                ],
            ]);
    }

    public function test_can_fetch_automotive_and_electronics_categories(): void
    {
        $response = $this->getJson('/api/multimodal/categories');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('total_categories', 4)
            ->assertJsonStructure([
                'status',
                'total_categories',
                'categories' => [
                    '*' => [
                        'key',
                        'name',
                        'english_name',
                        'subcategories',
                        'primary_mode',
                        'recommended_modes',
                        'special_handling',
                        'compliance',
                    ],
                ],
            ]);

        $keys = collect($response->json('categories'))->pluck('key')->all();
        $this->assertContains('AUTOMOTIVE', $keys);
        $this->assertContains('ELECTRONICS', $keys);
        $this->assertContains('EV_BATTERY', $keys);
        $this->assertContains('PRECISION_TECH', $keys);
    }

    public function test_can_fetch_multimodal_routes(): void
    {
        $response = $this->getJson('/api/multimodal/routes');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'routes' => [
                    '*' => [
                        'route_id',
                        'name',
                        'origin',
                        'destination',
                        'modes',
                        'primary_cargo',
                        'legs' => [
                            '*' => [
                                'leg',
                                'mode',
                                'from',
                                'to',
                                'est_time',
                                'carrier_type',
                            ],
                        ],
                    ],
                ],
            ]);
    }

    public function test_can_fetch_multimodal_hubs(): void
    {
        $response = $this->getJson('/api/multimodal/hubs');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'total_hubs',
                'airports',
                'industrial_hubs',
                'seaports',
                'all',
            ]);

        $this->assertNotEmpty($response->json('airports'));
        $this->assertNotEmpty($response->json('industrial_hubs'));
    }

    public function test_can_simulate_multimodal_route(): void
    {
        $payload = [
            'origin' => 'CNSZ-IND',
            'destination' => 'IDCKR-IND',
            'cargo_category' => 'ELECTRONICS',
            'weight_kg' => 2500,
            'urgency' => 'EXPRESS',
        ];

        $response = $this->postJson('/api/multimodal/simulate-route', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('request.cargo_category', 'ELECTRONICS')
            ->assertJsonPath('recommendation.primary_mode', 'AIR')
            ->assertJsonStructure([
                'status',
                'request',
                'recommendation' => [
                    'primary_mode',
                    'transport_strategy',
                    'estimated_transit_hours',
                    'estimated_transit_days',
                    'estimated_cost_usd',
                    'estimated_carbon_kg_co2',
                ],
                'multimodal_breakdown' => [
                    'leg_1_first_mile',
                    'leg_2_long_haul',
                    'leg_3_last_mile',
                ],
                'handling_protocols',
                'certifications_required',
            ]);
    }

    public function test_weather_voyage_supports_air_and_road_modes(): void
    {
        $airResponse = $this->getJson('/api/weather/voyage?origin=CGK-AIR&destination=HND-AIR&mode=AIR');

        $airResponse->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('voyage.transport_mode', 'AIR')
            ->assertJsonStructure([
                'voyage' => [
                    'mode_telemetry' => [
                        'flight_corridor',
                        'turbulence_index',
                        'runway_visibility_km',
                        'jetstream_wind_knots',
                    ],
                ],
            ]);

        $roadResponse = $this->getJson('/api/weather/voyage?origin=IDTPP&destination=IDCKR-IND&mode=ROAD');

        $roadResponse->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('voyage.transport_mode', 'ROAD')
            ->assertJsonStructure([
                'voyage' => [
                    'mode_telemetry' => [
                        'highway_corridor',
                        'surface_status',
                        'crosswind_risk',
                        'road_visibility_km',
                    ],
                ],
            ]);
    }

    public function test_can_create_and_filter_shipment_by_transport_mode_and_cargo_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $carrier = Carrier::create([
            'name' => 'Boeing Air Transport',
            'code' => 'BOEINGAIR',
            'contact_email' => 'air@boeing.test',
            'transport_mode' => 'AIR',
        ]);
        $origin = Location::create([
            'name' => 'Tokyo Haneda Air Hub',
            'code' => 'HND',
            'type' => 'airport',
            'city' => 'Tokyo',
            'country' => 'Japan',
            'latitude' => 35.5494,
            'longitude' => 139.7798,
        ]);
        $dest = Location::create([
            'name' => 'Soekarno-Hatta Air Hub',
            'code' => 'CGK',
            'type' => 'airport',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.1275,
            'longitude' => 106.6537,
        ]);

        $createResponse = $this->actingAs($admin)->postJson('/api/shipments', [
            'shipment_number' => 'SHP-2026-AIR-001',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
            'cargo_type' => 'DRY_CONTAINER',
            'transport_mode' => 'AIR',
            'cargo_category' => 'ELECTRONICS',
            'vehicle_identifier' => 'Boeing 777F #PK-CRG',
            'expected_departure' => now()->toISOString(),
            'expected_arrival' => now()->addDays(2)->toISOString(),
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.transport_mode', 'AIR')
            ->assertJsonPath('data.cargo_category', 'ELECTRONICS')
            ->assertJsonPath('data.vehicle_identifier', 'Boeing 777F #PK-CRG')
            ->assertJsonPath('data.mode_meta.icon', '✈️');

        // Test filtering shipments by transport_mode
        $filterResponse = $this->actingAs($admin)->getJson('/api/shipments?transport_mode=AIR');
        $filterResponse->assertStatus(200);
        $this->assertCount(1, $filterResponse->json('data'));
        $this->assertEquals('AIR', $filterResponse->json('data.0.transport_mode'));

        // Test filtering by non-matching mode
        $emptyFilterResponse = $this->actingAs($admin)->getJson('/api/shipments?transport_mode=SEA');
        $emptyFilterResponse->assertStatus(200);
        $this->assertCount(0, $emptyFilterResponse->json('data'));
    }
}
