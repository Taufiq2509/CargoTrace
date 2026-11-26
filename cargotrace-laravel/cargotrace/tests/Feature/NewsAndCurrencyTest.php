<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NewsAndCurrencyTest extends TestCase
{
    public function test_can_fetch_latest_maritime_news(): void
    {
        $response = $this->getJson('/api/news/latest');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'updated_at',
                'news' => [
                    '*' => [
                        'id',
                        'title',
                        'category',
                        'image',
                        'summary',
                        'source',
                        'impact',
                    ],
                ],
            ]);

        $this->assertGreaterThan(0, count($response->json('news')));
    }

    public function test_can_refresh_latest_maritime_news(): void
    {
        $response = $this->getJson('/api/news/latest?refresh=1');

        $response->assertStatus(200);
        $this->assertGreaterThan(0, count($response->json('news')));
    }

    public function test_can_fetch_news_from_gnews_api_when_key_configured(): void
    {
        Config::set('services.gnews.key', 'test-gnews-api-key');

        Http::fake([
            'https://gnews.io/api/v4/search*' => Http::response([
                'totalArticles' => 2,
                'articles' => [
                    [
                        'title' => 'Red Sea Shipping Tensions Prompt Carrier Diversions',
                        'description' => 'Global carriers divert around the Cape of Good Hope amid maritime risks.',
                        'content' => 'Full report on ocean container transit delays...',
                        'url' => 'https://example.com/red-sea-shipping',
                        'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd',
                        'publishedAt' => '2026-11-10T02:00:00Z',
                        'source' => [
                            'name' => 'Maritime Global Wire',
                            'url' => 'https://example.com',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->getJson('/api/news/latest?refresh=1');

        $response->assertStatus(200);
        $this->assertTrue($response->json('has_gnews_key'));
        $this->assertStringContainsString('GNews API', $response->json('provider'));

        $news = $response->json('news');
        $this->assertNotEmpty($news);
        $this->assertEquals('Red Sea Shipping Tensions Prompt Carrier Diversions', $news[0]['title']);
    }

    public function test_news_page_loads_successfully(): void
    {
        $response = $this->get('/news');
        $response->assertStatus(200);
        $response->assertSee('Pusat Intelijen');
    }

    public function test_can_fetch_currency_rates(): void
    {
        $response = $this->getJson('/api/currency/rates');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'base',
                'rates',
            ]);
    }

    public function test_can_convert_currency(): void
    {
        $response = $this->postJson('/api/currency/convert', [
            'amount' => 100,
            'from' => 'USD',
            'to' => 'IDR',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'from' => 'USD',
                'to' => 'IDR',
            ]);

        $this->assertGreaterThan(1000000, $response->json('converted_amount'));
    }
}

