<?php

namespace Tests\Feature;

use Tests\TestCase;

class AiAnalysisTest extends TestCase
{
    public function test_can_generate_ai_analysis_for_geopolitical_article(): void
    {
        $response = $this->postJson('/api/news/ai-analyze', [
            'title' => 'Eskalasi Geopolitik Laut Merah: Serangan Drone di Selat Bab el-Mandeb',
            'summary' => 'Armada kapal kontainer dialihkan memutari Tanjung Harapan.',
            'category' => 'KONFLIK JALUR LAUT & SELAT',
            'affected_routes' => ['Selat Bab el-Mandeb', 'Terusan Suez', 'Tanjung Harapan'],
            'source' => 'Lloyd\'s List Intelligence',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'ai_engine',
                'timestamp',
                'risk_metrics' => [
                    'score',
                    'level',
                    'chokepoint',
                    'threat_vector',
                ],
                'operational_impact' => [
                    'delay_estimate',
                    'cost_impact',
                    'recommended_bypass',
                ],
                'executive_summary',
                'action_plans' => [
                    'for_consignee',
                    'for_forwarder',
                ],
            ]);

        $this->assertEquals('KRITIS', $response->json('risk_metrics.level'));
        $this->assertGreaterThanOrEqual(80, $response->json('risk_metrics.score'));
    }

    public function test_can_ask_ai_interactive_maritime_questions(): void
    {
        $response = $this->postJson('/api/news/ai-ask', [
            'query' => 'Berapa perkiraan tambahan biaya freight per kontainer?',
            'context' => [
                'title' => 'Eskalasi Laut Merah',
            ],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'ai_engine',
                'query',
                'topic_category',
                'response',
                'suggested_questions',
            ]);

        $this->assertStringContainsString('War Risk Surcharge', $response->json('response'));
    }

    public function test_ai_ask_validates_query(): void
    {
        $response = $this->postJson('/api/news/ai-ask', []);
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['query']);
    }

    public function test_can_resolve_exception_with_ai(): void
    {
        $response = $this->postJson('/api/ai/exception-resolve', [
            'type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'shipment_number' => 'SHP-2026-0099',
            'location_name' => 'Tanjung Priok',
            'cargo_type' => 'Semiconductor Wafers',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'ai_engine',
                'exception_type',
                'root_cause_analysis',
                'resolution_eta',
                'demurrage_risk',
                'mitigation_sop',
                'customer_message_draft',
                'preventive_strategy',
            ]);

        $this->assertStringContainsString('INSW/CEISA', implode(' ', $response->json('mitigation_sop')));
    }

    public function test_can_assess_shipment_health_with_ai(): void
    {
        $response = $this->postJson('/api/ai/shipment-assess', [
            'shipment_number' => 'SHP-2026-0012',
            'current_status' => 'IN_TRANSIT',
            'is_delayed' => true,
            'delay_minutes' => 720,
            'delay_severity' => 'HIGH',
            'open_exceptions_count' => 1,
            'origin' => ['city' => 'Singapore'],
            'destination' => ['city' => 'Rotterdam'],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'ai_engine',
                'shipment_number',
                'health_score',
                'health_grade',
                'route',
                'risk_factors',
                'executive_brief',
                'priority_recommendations',
            ]);

        $this->assertLessThanOrEqual(60, $response->json('health_score'));
    }
}

