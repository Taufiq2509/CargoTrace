<?php

use App\Models\Carrier;
use App\Models\Location;
use App\Models\User;
use Carbon\Carbon;

test('can fetch seven day predictive forecast', function () {
    $user = User::factory()->admin()->create();

    $response = $this->actingAs($user)
        ->getJson('/api/reports/forecasting');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'status',
            'data' => [
                'summary' => [
                    'forecast_window_days',
                    'projected_total_arrivals',
                    'projected_on_time_count',
                    'projected_at_risk_count',
                    'projected_delayed_count',
                    'projected_on_time_rate',
                    'confidence_score',
                ],
                'daily_timeline' => [
                    '*' => [
                        'date',
                        'label',
                        'total',
                        'on_time',
                        'at_risk',
                        'delayed',
                    ],
                ],
                'high_risk_shipments',
                'carrier_risk_matrix' => [
                    '*' => [
                        'carrier_id',
                        'name',
                        'code',
                        'delay_probability',
                        'risk_tier',
                        'primary_risk_factor',
                    ],
                ],
            ],
        ]);
});

test('can estimate route transit days', function () {
    $user = User::factory()->operator()->create();

    $origin = Location::factory()->create([
        'name' => 'Tokyo Gateway',
        'code' => 'JPTYO',
        'latitude' => 35.6197,
        'longitude' => 139.7788,
    ]);

    $destination = Location::factory()->create([
        'name' => 'Port of Los Angeles',
        'code' => 'USLAX',
        'latitude' => 33.7432,
        'longitude' => -118.2673,
    ]);

    $response = $this->actingAs($user)
        ->postJson('/api/forecast/route', [
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'departure_date' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'status',
            'data' => [
                'distance_nautical_miles',
                'distance_km',
                'estimated_transit_days',
                'sailing_days',
                'departure_date',
                'suggested_arrival_date',
                'formatted_suggested_arrival',
                'route_title',
            ],
        ]);

    expect($response->json('data.distance_nautical_miles'))->toBeGreaterThan(0);
    expect($response->json('data.estimated_transit_days'))->toBeGreaterThanOrEqual(3);
});
