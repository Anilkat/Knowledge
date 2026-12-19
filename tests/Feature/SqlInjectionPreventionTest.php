<?php

namespace Tests\Feature;

use Tests\TestCase;

class SqlInjectionPreventionTest extends TestCase
{
    public function test_normal_request_passes_sql_injection_middleware(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_malicious_query_parameter_is_blocked_with_403(): void
    {
        $response = $this->get('/login?email=' . urlencode("' OR 1=1 --"));

        $response->assertStatus(403);
    }

    public function test_malicious_api_payload_returns_403_json(): void
    {
        $response = $this->getJson('/api/non-existent?q=' . urlencode('1 UNION SELECT * FROM users'));

        $response->assertStatus(403)
            ->assertJson(['message' => 'Invalid request input detected.']);
    }
}
