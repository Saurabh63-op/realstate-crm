<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleBasedAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_cannot_access_builder_routes(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);

        $this->actingAs($agent)->get('/builder/dashboard')->assertForbidden();
        $this->actingAs($agent)->get('/builder/leads')->assertForbidden();
    }

    public function test_builder_cannot_access_agent_routes(): void
    {
        $builder = User::factory()->create(['role' => 'builder']);

        $this->actingAs($builder)->get('/agent/dashboard')->assertForbidden();
        $this->actingAs($builder)->get('/agent/leads')->assertForbidden();
    }

    public function test_customer_cannot_access_builder_or_agent_routes(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get('/builder/dashboard')->assertForbidden();
        $this->actingAs($customer)->get('/agent/dashboard')->assertForbidden();
    }

    public function test_customer_login_redirects_to_customer_dashboard(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
            'email' => 'cust@test.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'cust@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/customer/dashboard');
    }

    public function test_agent_login_redirects_to_agent_dashboard(): void
    {
        $agent = User::factory()->create([
            'role' => 'agent',
            'email' => 'ag@test.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'ag@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/agent/dashboard');
    }
}
