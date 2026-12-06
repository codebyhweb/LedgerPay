<?php

namespace Tests\Feature;

use Tests\TestCase;

class MigrationEndpointTest extends TestCase
{
    public function test_migration_url_responds_with_html_dashboard(): void
    {
        $response = $this->get('/migrate?action=status');

        $response->assertStatus(200);
        $response->assertSee('PAYTREL');
        $response->assertSee('Migration Center');
    }

    public function test_migration_url_responds_with_json_when_requested(): void
    {
        $response = $this->getJson('/migrate?action=status');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'connection',
            'action',
            'exit_code',
            'output',
        ]);
        $this->assertEquals('status', $response->json('action'));
    }

    public function test_api_v1_migration_endpoint_works(): void
    {
        $response = $this->getJson('/api/v1/migrate?action=status');

        $response->assertStatus(200);
        $this->assertTrue($response->json('success'));
    }
}
