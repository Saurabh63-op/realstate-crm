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

class PaymentRecordingTest extends TestCase
{
    use RefreshDatabase;

    public function test_builder_can_record_payment_and_sync_paid_amount(): void
    {
        $builder = User::factory()->create(['role' => 'builder']);
        $booking = $this->createBooking();

        $response = $this->actingAs($builder)->post('/builder/payments', [
            'booking_id' => $booking->id,
            'amount' => 250000,
            'payment_method' => 'NEFT',
            'transaction_id' => 'TXN123456',
            'paid_date' => now()->toDateString(),
            'remarks' => 'Token payment',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $booking->refresh();
        $this->assertEquals(250000, (float) $booking->paid_amount);
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'amount' => 250000,
            'status' => 'paid',
        ]);
    }

    public function test_builder_can_generate_payment_invoice(): void
    {
        $builder = User::factory()->create(['role' => 'builder']);
        $booking = $this->createBooking();
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'milestone' => 'Booking Token',
            'amount' => 100000,
            'due_date' => now(),
            'paid_date' => now(),
            'status' => 'paid',
            'payment_method' => 'UPI',
            'transaction_id' => 'TXNINV001',
        ]);
        $booking->syncPaidAmount();

        $response = $this->actingAs($builder)->get("/builder/payments/{$payment->id}/invoice");

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    private function createBooking(): Booking
    {
        $builder = User::factory()->create(['role' => 'builder']);
        $agent = User::factory()->create(['role' => 'agent']);
        $property = Property::create([
            'builder_id' => $builder->id,
            'name' => 'Payment Test Project',
            'location' => 'Pune',
            'address' => 'Test Address',
            'status' => 'active',
        ]);
        $unit = Unit::create([
            'property_id' => $property->id,
            'unit_number' => 'C-303',
            'type' => '2BHK',
            'size_sqft' => 1100,
            'price' => 6000000,
            'status' => 'sold',
        ]);
        $lead = Lead::create([
            'agent_id' => $agent->id,
            'client_name' => 'Payment Client',
            'client_phone' => '+91 7777777777',
            'client_email' => 'payment@example.com',
            'property_id' => $property->id,
            'unit_id' => $unit->id,
            'source' => 'walk_in',
            'status' => 'booked',
        ]);

        return Booking::create([
            'lead_id' => $lead->id,
            'property_id' => $property->id,
            'unit_id' => $unit->id,
            'agent_id' => $agent->id,
            'total_amount' => 6000000,
            'paid_amount' => 0,
            'booking_date' => now(),
            'status' => 'confirmed',
        ]);
    }
}
