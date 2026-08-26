<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuilderLeadAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_builder_can_assign_lead_to_agent(): void
    {
        $builder = User::factory()->create(['role' => 'builder']);
        $agent = User::factory()->create(['role' => 'agent']);
        $lead = $this->createUnassignedLead();

        $response = $this->actingAs($builder)->post("/builder/leads/{$lead->id}/assign", [
            'agent_id' => $agent->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'agent_id' => $agent->id,
        ]);
        $this->assertDatabaseHas('activities', [
            'lead_id' => $lead->id,
            'action' => 'lead_assigned',
        ]);
    }

    private function createUnassignedLead(): Lead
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
            'unit_number' => 'B-202',
            'type' => '3BHK',
            'size_sqft' => 1400,
            'price' => 8000000,
            'status' => 'available',
        ]);

        return Lead::create([
            'agent_id' => null,
            'client_name' => 'Unassigned Lead',
            'client_phone' => '+91 8888888888',
            'property_id' => $property->id,
            'unit_id' => $unit->id,
            'source' => 'referral',
            'status' => 'new',
        ]);
    }
}
