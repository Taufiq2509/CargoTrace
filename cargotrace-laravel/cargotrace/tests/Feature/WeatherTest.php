<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeatherTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_default_current_weather(): void
    {
        $response = $this->getJson('/api/weather/current');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'data' => [
                    'code',
                    'name',
                    'city',
                    'country',
                    'weather' => [
                        'temperature_c',
                        'wind_knots',
                        'condition',
                    ],
                ],
            ]);
    }

    public function test_can_fetch_weather_by_port_code(): void
    {
        $response = $this->getJson('/api/weather/current?code=SGSIN');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.code', 'SGSIN')
            ->assertJsonPath('data.city', 'Singapore');
    }

    public function test_returns_404_for_invalid_port_code(): void
    {
        $response = $this->getJson('/api/weather/current?code=NON_EXISTENT_PORT');

        $response->assertStatus(404)
            ->assertJsonPath('status', 'error');
    }

    public function test_can_fetch_weather_by_coordinates(): void
    {
        $response = $this->getJson('/api/weather/current?lat=51.95&lng=4.14');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'latitude',
                'longitude',
                'weather' => [
                    'temperature_c',
                    'wind_knots',
                    'condition',
                    'wave_height_m',
                ],
            ]);
    }

    public function test_can_fetch_all_ports_weather(): void
    {
        $response = $this->getJson('/api/weather/ports?limit=10');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'total_ports',
                'ports' => [
                    '*' => [
                        'code',
                        'name',
                        'city',
                        'continent',
                        'weather',
                    ],
                ],
            ]);
    }

    public function test_can_search_weather_by_port_or_city(): void
    {
        $response = $this->getJson('/api/weather/search?q=Rotterdam');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('query', 'Rotterdam');

        $this->assertNotEmpty($response->json('results'));
    }

    public function test_can_fetch_global_weather_overview(): void
    {
        $response = $this->getJson('/api/weather/overview');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'summary_stats' => [
                    'calm_ports',
                    'moderate_ports',
                    'advisory_risk_ports',
                    'avg_temperature_c',
                    'avg_wind_knots',
                ],
                'major_hubs_weather',
            ]);
    }

    public function test_can_fetch_countries_weather(): void
    {
        $response = $this->getJson('/api/weather/countries');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'total_countries',
                'countries' => [
                    '*' => [
                        'country',
                        'country_code',
                        'country_flag',
                        'continent',
                        'ports_count',
                        'avg_temperature_c',
                        'avg_wind_knots',
                        'avg_wave_height_m',
                        'sea_state',
                        'ports',
                    ],
                ],
            ]);

        $this->assertGreaterThan(10, $response->json('total_countries'));
    }

    public function test_can_filter_ports_by_country(): void
    {
        $response = $this->getJson('/api/weather/ports?country=Indonesia');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $ports = $response->json('ports');
        $this->assertNotEmpty($ports);
        foreach ($ports as $port) {
            $this->assertEquals('Indonesia', $port['country']);
            $this->assertEquals('🇮🇩', $port['country_flag']);
            $this->assertEquals('ID', $port['country_code']);
        }
    }

    public function test_can_fetch_voyage_weather_between_countries(): void
    {
        $response = $this->getJson('/api/weather/voyage?origin=IDTPP&destination=USLAX');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'voyage' => [
                    'origin' => ['country', 'country_flag', 'country_code', 'weather'],
                    'destination' => ['country', 'country_flag', 'country_code', 'weather'],
                    'in_transit' => ['ocean_basin', 'coordinates', 'weather', 'sea_state'],
                    'corridor_risk' => ['level', 'color', 'advisory'],
                    'voyage_summary',
                ],
            ]);

        $this->assertStringContainsString('Indonesia', $response->json('voyage.origin.country'));
        $this->assertStringContainsString('United States', $response->json('voyage.destination.country'));
    }

    public function test_can_fetch_airports_weather(): void
    {
        $response = $this->getJson('/api/weather/airports');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'total_airports',
                'airports' => [
                    '*' => [
                        'code',
                        'icao',
                        'name',
                        'city',
                        'country',
                        'country_code',
                        'weather',
                        'aviation_telemetry' => [
                            'flight_category',
                            'turbulence_index',
                            'runway_visibility_km',
                            'crosswind_knots',
                        ],
                    ],
                ],
            ]);

        $this->assertGreaterThanOrEqual(20, $response->json('total_airports'));
    }

    public function test_can_fetch_trucking_hubs_weather(): void
    {
        $response = $this->getJson('/api/weather/trucking-hubs');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'total_hubs',
                'hubs' => [
                    '*' => [
                        'code',
                        'name',
                        'city',
                        'country',
                        'country_code',
                        'highway',
                        'weather',
                        'road_telemetry' => [
                            'surface_status',
                            'pavement_temp_c',
                            'road_visibility_km',
                            'advisory',
                        ],
                    ],
                ],
            ]);

        $this->assertGreaterThanOrEqual(18, $response->json('total_hubs'));
    }

    public function test_weather_frontend_page_loads_successfully(): void
    {
        $response = $this->get('/weather');

        $response->assertStatus(200)
            ->assertSee('Real-Time Multi-Modal Global Weather', false);
    }
}
