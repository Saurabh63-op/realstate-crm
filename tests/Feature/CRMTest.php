<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Unit;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CRMTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed basic settings
        \Illuminate\Support\Facades\DB::table('settings')->insert([
            ['key' => 'company_name', 'value' => 'Real Estate CRM'],
            ['key' => 'default_commission_rate', 'value' => '2.5'],
            ['key' => 'notification_email', 'value' => 'builder@demo.com'],
        ]);
    }

    public function test_agent_login_and_lead_status_update()
    {
        $agent = User::create([
            'name' => 'Agent Test',
            'email' => 'agent@test.com',
            'password' => bcrypt('password'),
            'role' => 'agent',
        ]);

        $builder = User::create([
            'name' => 'Builder Test',
            'email' => 'builder@test.com',
            'password' => bcrypt('password'),
            'role' => 'builder',
        ]);

        $property = Property::create([
            'builder_id' => $builder->id,
            'name' => 'Test Property',
            'location' => 'Mumbai',
            'address' => 'Test Address',
            'price_range' => '₹1Cr',
            'status' => 'active',
        ]);

        $lead = Lead::create([
            'agent_id' => $agent->id,
            'client_name' => 'Client Test',
            'client_phone' => '+919999999999',
            'client_email' => 'client@test.com',
            'property_id' => $property->id,
            'source' => 'website',
            'status' => 'new',
        ]);

        // Login as agent
        $response = $this->post('/login', [
            'email' => 'agent@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/agent/dashboard');
        $this->assertAuthenticatedAs($agent);

        // Update lead status
        $response = $this->post("/agent/leads/{$lead->id}", [
            'status' => 'contacted',
            'requirements' => 'Wants sea view',
        ]);

        $response->assertRedirect();
        $this->assertEquals('contacted', $lead->fresh()->status);
        $this->assertEquals('Wants sea view', $lead->fresh()->requirements);
        
        // Check activity logged
        $this->assertDatabaseHas('activities', [
            'lead_id' => $lead->id,
            'action' => 'status_changed',
        ]);
    }

    public function test_builder_lead_assignment()
    {
        $agent = User::create([
            'name' => 'Agent Test',
            'email' => 'agent@test.com',
            'password' => bcrypt('password'),
            'role' => 'agent',
        ]);

        $builder = User::create([
            'name' => 'Builder Test',
            'email' => 'builder@test.com',
            'password' => bcrypt('password'),
            'role' => 'builder',
        ]);

        $property = Property::create([
            'builder_id' => $builder->id,
            'name' => 'Test Property',
            'location' => 'Mumbai',
            'address' => 'Test Address',
            'price_range' => '₹1Cr',
            'status' => 'active',
        ]);

        $lead = Lead::create([
            'agent_id' => null,
            'client_name' => 'Client Test',
            'client_phone' => '+919999999999',
            'client_email' => 'client@test.com',
            'property_id' => $property->id,
            'source' => 'website',
            'status' => 'new',
        ]);

        $this->actingAs($builder);

        $response = $this->post("/builder/leads/{$lead->id}/assign", [
            'agent_id' => $agent->id,
        ]);

        $response->assertRedirect();
        $this->assertEquals($agent->id, $lead->fresh()->agent_id);
    }

    public function test_payment_recording_and_invoice_generation()
    {
        $agent = User::create([
            'name' => 'Agent Test',
            'email' => 'agent@test.com',
            'password' => bcrypt('password'),
            'role' => 'agent',
        ]);

        $builder = User::create([
            'name' => 'Builder Test',
            'email' => 'builder@test.com',
            'password' => bcrypt('password'),
            'role' => 'builder',
        ]);

        $property = Property::create([
            'builder_id' => $builder->id,
            'name' => 'Test Property',
            'location' => 'Mumbai',
            'address' => 'Test Address',
            'price_range' => '₹1Cr',
            'status' => 'active',
        ]);

        $unit = Unit::create([
            'property_id' => $property->id,
            'unit_number' => 'A-101',
            'floor' => 1,
            'block' => 'A',
            'type' => '2BHK',
            'size_sqft' => 1000,
            'price' => 5000000,
            'status' => 'available',
        ]);

        $lead = Lead::create([
            'agent_id' => $agent->id,
            'client_name' => 'Client Test',
            'client_phone' => '+919999999999',
            'client_email' => 'client@test.com',
            'property_id' => $property->id,
            'source' => 'website',
            'status' => 'booked',
        ]);

        $booking = Booking::create([
            'lead_id' => $lead->id,
            'property_id' => $property->id,
            'unit_id' => $unit->id,
            'agent_id' => $agent->id,
            'total_amount' => 5000000,
            'paid_amount' => 0,
            'booking_date' => now(),
            'status' => 'confirmed',
        ]);

        $this->actingAs($agent);

        // Record a payment
        $response = $this->post('/agent/payments', [
            'booking_id' => $booking->id,
            'amount' => 1000000,
            'payment_method' => 'UPI',
            'transaction_id' => 'TXN12345',
            'paid_date' => now()->format('Y-m-d'),
        ]);

        $response->assertRedirect();
        
        // Verify payment is saved
        $payment = Payment::first();
        $this->assertNotNull($payment);
        $this->assertEquals(1000000, $payment->amount);
        $this->assertEquals('paid', $payment->status);

        // Check if paid_amount was updated on booking
        $this->assertEquals(1000000, $booking->fresh()->paid_amount);

        // Generate invoice PDF
        $response = $this->get("/agent/payments/{$payment->id}/invoice");
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_role_based_route_access_controls()
    {
        $builder = User::create([
            'name' => 'Builder Test',
            'email' => 'builder@test.com',
            'password' => bcrypt('password'),
            'role' => 'builder',
        ]);

        $agent = User::create([
            'name' => 'Agent Test',
            'email' => 'agent@test.com',
            'password' => bcrypt('password'),
            'role' => 'agent',
        ]);

        $customer = User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        // 1. Agent trying to access Builder dashboard (should fail with 403)
        $this->actingAs($agent);
        $response = $this->get('/builder/dashboard');
        $response->assertStatus(403);

        // 2. Builder trying to access Agent dashboard (should fail with 403)
        $this->actingAs($builder);
        $response = $this->get('/agent/dashboard');
        $response->assertStatus(403);

        // 3. Customer trying to access Builder or Agent dashboard (should fail with 403)
        $this->actingAs($customer);
        $response = $this->get('/builder/dashboard');
        $response->assertStatus(403);
        $response = $this->get('/agent/dashboard');
        $response->assertStatus(403);

        // 4. Customer accessing Customer dashboard (should succeed)
        $response = $this->get('/customer/dashboard');
        $response->assertStatus(200);
    }
}
