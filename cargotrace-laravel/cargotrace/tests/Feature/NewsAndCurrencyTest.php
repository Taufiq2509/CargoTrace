<?php

namespace Tests\Feature;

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

