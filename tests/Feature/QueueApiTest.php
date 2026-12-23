<?php

namespace Tests\Feature;

use Tests\TestCase;

class QueueApiTest extends TestCase
{
    public function test_snapshot_endpoint_returns_expected_keys(): void
    {
        $response = $this->getJson('/api/queue');

        $response->assertStatus(200)
            ->assertJsonStructure(['waiting', 'called', 'done']);
    }

    public function test_issue_ticket_rejects_unknown_service(): void
    {
        // Note: currently throws uncaught InvalidArgumentException (500)
        $response = $this->postJson('/api/queue/tickets', [
            'service_type' => 'unknown',
        ]);

        $response->assertStatus(500);
    }
}
