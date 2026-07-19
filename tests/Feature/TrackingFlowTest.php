<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrackingFlowTest extends TestCase
{
    public function test_tracking_page_is_accessible(): void
    {
        $response = $this->get('/tracking');

        $response->assertStatus(200);
    }
}
