<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CurrencyApiTest extends TestCase
{
    public function test_currencies_api_returns_successful_response(): void
    {
        $response = $this->getJson('/api/currencies');

        $response->assertStatus(200);
    }
}
