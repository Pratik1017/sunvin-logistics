<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_super_admin_can_access_admin_dashboard(): void
    {
        $user = User::where('role', 'super_admin')->firstOrFail();
        $this->actingAs($user)->get('/admin/dashboard')->assertOk();
    }

    public function test_operations_manager_can_access_admin_dashboard(): void
    {
        $user = User::where('role', 'operations_manager')->firstOrFail();
        $this->actingAs($user)->get('/admin/dashboard')->assertOk();
    }

    public function test_hub_manager_can_access_admin_dashboard(): void
    {
        $user = User::where('role', 'hub_manager')->firstOrFail();
        $this->actingAs($user)->get('/admin/dashboard')->assertOk();
    }

    public function test_customer_can_access_client_dashboard(): void
    {
        $user = User::where('role', 'customer')->firstOrFail();
        $this->actingAs($user)->get('/client/dashboard')->assertOk();
    }

    public function test_driver_can_access_driver_dashboard(): void
    {
        $user = User::where('role', 'driver')->firstOrFail();
        $this->actingAs($user)->get('/driver/dashboard')->assertOk();
    }
}
