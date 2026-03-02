<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Verify the API health endpoint is reachable.
     */
    public function test_api_is_reachable(): void
    {
        // The /up health endpoint is registered by Laravel automatically
        $response = $this->get('/up');
        $response->assertStatus(200);
    }
}
