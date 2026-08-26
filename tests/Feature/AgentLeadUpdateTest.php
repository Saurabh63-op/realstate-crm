<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentLeadUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_can_update_own_lead_status(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $lead = $this->createLeadForAgent($agent, ['status' => 'new']);

        $response = $this->actingAs($agent)->post("/agent/leads/{$lead->id}", [
            'status' => 'negotiation',
            'requirements' => 'Prefers east-facing unit',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'status' => 'negotiation',
            'requirements' => 'Prefers east-facing unit',
        ]);
        $this->assertDatabaseHas('activities', [
            'lead_id' => $lead->id,
            'action' => 'status_changed',
        ]);
    }

    public function test_agent_cannot_update_another_agents_lead(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $otherAgent = User::factory()->create(['role' => 'agent']);
        $lead = $this->createLeadForAgent($otherAgent);

        $response = $this->actingAs($agent)->post("/agent/leads/{$lead->id}", [
            'status' => 'booked',
        ]);

        $response->assertForbidden();
    }

    public function test_agent_cannot_view_another_agents_lead(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $otherAgent = User::factory()->create(['role' => 'agent']);
        $lead = $this->createLeadForAgent($otherAgent);

        $response = $this->actingAs($agent)->get("/agent/leads/{$lead->id}");

        $response->assertForbidden();
    }

    private function createLeadForAgent(User $agent, array $overrides = []): Lead
    {
        $builder = User::factory()->create(['role' => 'builder']);
        $property = Property::create([
            'builder_id' => $builder->id,
            'name' => 'Test Towers',
            'location' => 'Mumbai',
            'address' => 'Test Address',
            'status' => 'active',
        ]);
        $unit = Unit::create([
            'property_id' => $property->id,
            'unit_number' => 'A-101',
            'type' => '2BHK',
            'size_sqft' => 1000,
            'price' => 5000000,
            'status' => 'available',
        ]);

        return Lead::create(array_merge([
            'agent_id' => $agent->id,
            'client_name' => 'Test Client',
            'client_phone' => '+91 9999999999',
            'client_email' => 'client@example.com',
            'property_id' => $property->id,
            'unit_id' => $unit->id,
            'source' => 'website',
            'status' => 'new',
        ], $overrides));
    }
}
