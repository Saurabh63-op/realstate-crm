<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Property, Unit, Lead, Followup, SiteVisit, Booking, Payment, Commission, Activity, Setting};
use Carbon\Carbon;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        Setting::setValue('company_name', 'Real Estate CRM');
        Setting::setValue('default_commission_rate', '2.5');
        Setting::setValue('notification_email', 'builder@demo.com');

        $builder = User::create([
            'name' => 'Rajesh Mehta',
            'email' => 'builder@demo.com',
            'password' => Hash::make('password'),
            'role' => 'builder',
            'phone' => '+91 98765 43210',
            'is_active' => true,
            'commission_rate' => 0,
        ]);

        $mainAgent = User::create([
            'name' => 'Priya Sharma',
            'email' => 'agent@demo.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'phone' => '+91 98765 11111',
            'is_active' => true,
            'commission_rate' => 2.5,
        ]);

        $agents = collect([$mainAgent]);
        foreach ([
            ['Amit Kumar', 'amit@demo.com', '+91 98765 22222', 2.0],
            ['Neha Singh', 'neha@demo.com', '+91 98765 33333', 2.5],
            ['Vikram Patel', 'vikram@demo.com', '+91 98765 44444', 3.0],
        ] as [$n, $e, $p, $cr]) {
            $agents->push(User::create([
                'name' => $n,
                'email' => $e,
                'password' => Hash::make('password'),
                'role' => 'agent',
                'phone' => $p,
                'is_active' => true,
                'commission_rate' => $cr,
            ]));
        }

        User::create([
            'name' => 'Rohan Gupta',
            'email' => 'customer@demo.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '+91 98765 55555',
            'is_active' => true,
            'commission_rate' => 0,
        ]);

        $properties = collect();
        foreach ([
            ['Skyline Heights', 'Mumbai', 'Andheri West, Mumbai', '₹80L - ₹2.5Cr'],
            ['Green Valley Residency', 'Bangalore', 'Whitefield, Bangalore', '₹45L - ₹1.2Cr'],
            ['Palm Grove Towers', 'Gurgaon', 'Sector 62, Gurgaon', '₹1Cr - ₹3Cr'],
            ['Lakeview Enclave', 'Pune', 'Hinjewadi, Pune', '₹35L - ₹90L'],
            ['Sunrise Villas', 'Mumbai', 'Thane, Mumbai', '₹1.5Cr - ₹4Cr'],
        ] as [$name, $location, $address, $priceRange]) {
            $properties->push(Property::create([
                'builder_id' => $builder->id,
                'name' => $name,
                'description' => "Premium residential project in {$location}.",
                'location' => $location,
                'address' => $address,
                'total_units' => 12,
                'price_range' => $priceRange,
                'status' => 'active',
                'amenities' => ['pool', 'gym', 'parking', 'security'],
            ]));
        }

        $unitTypes = ['1BHK', '2BHK', '3BHK', '4BHK', 'Villa'];
        $units = collect();
        foreach ($properties as $property) {
            foreach (range(1, 12) as $i) {
                $type = $unitTypes[($i - 1) % count($unitTypes)];
                $price = match ($type) {
                    '1BHK' => 4500000,
                    '2BHK' => 7500000,
                    '3BHK' => 12000000,
                    '4BHK' => 18000000,
                    'Villa' => 35000000,
                    default => 5000000,
                };
                $units->push(Unit::create([
                    'property_id' => $property->id,
                    'unit_number' => strtoupper(substr($property->name, 0, 1)) . '-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                    'floor' => (int) ceil($i / 4),
                    'block' => chr(64 + (($i - 1) % 3) + 1),
                    'type' => $type,
                    'size_sqft' => match ($type) {
                        '1BHK' => 650, '2BHK' => 1050, '3BHK' => 1450, '4BHK' => 2100, 'Villa' => 3200,
                        default => 800,
                    },
                    'price' => $price,
                    'status' => $i <= 3 ? 'sold' : 'available',
                ]));
            }
        }

        $statuses = ['new', 'contacted', 'site_visit', 'negotiation', 'booked', 'closed_won', 'closed_lost'];
        $sources = ['facebook', 'google', 'website', 'referral', 'walk_in', 'other'];
        $firstNames = ['Rohan', 'Ananya', 'Karthik', 'Sneha', 'Arjun', 'Divya', 'Manish', 'Pooja'];
        $lastNames = ['Gupta', 'Reddy', 'Iyer', 'Nair', 'Joshi', 'Mehta', 'Shah', 'Desai'];

        $customerLead = null;
        $customerBooking = null;

        for ($i = 0; $i < 32; $i++) {
            $agent = $agents->random();
            $property = $properties->random();
            $unit = $units->where('property_id', $property->id)->random();
            $status = $statuses[$i % count($statuses)];
            $firstName = $firstNames[$i % count($firstNames)];
            $lastName = $lastNames[$i % count($lastNames)];

            $isCustomerLead = $i === 0;
            $clientEmail = $isCustomerLead ? 'customer@demo.com' : strtolower($firstName) . '.' . strtolower($lastName) . $i . '@example.com';
            $clientName = $isCustomerLead ? 'Rohan Gupta' : "{$firstName} {$lastName}";

            $lead = Lead::create([
                'agent_id' => $mainAgent->id,
                'client_name' => $clientName,
                'client_phone' => '+91 98' . str_pad((string) (10000000 + $i), 8, '0', STR_PAD_LEFT),
                'client_email' => $clientEmail,
                'property_id' => $property->id,
                'unit_id' => $unit->id,
                'budget_min' => $unit->price * 0.9,
                'budget_max' => $unit->price * 1.1,
                'source' => $sources[$i % count($sources)],
                'status' => $isCustomerLead ? 'closed_won' : $status,
                'requirements' => $isCustomerLead ? '3BHK with garden view, ready to move by Dec 2026.' : null,
                'created_at' => now()->subDays(rand(5, 90)),
            ]);

            Activity::create([
                'lead_id' => $lead->id,
                'user_id' => $mainAgent->id,
                'action' => 'lead_created',
                'description' => 'Lead captured via ' . $lead->source,
                'created_at' => $lead->created_at,
            ]);

            if (in_array($lead->status, ['contacted', 'site_visit', 'negotiation', 'booked', 'closed_won'])) {
                Followup::create([
                    'lead_id' => $lead->id,
                    'agent_id' => $lead->agent_id,
                    'followup_date' => now()->addDays(rand(1, 14)),
                    'type' => 'call',
                    'note' => 'Follow up on property interest.',
                    'is_completed' => false,
                ]);
            }

            if (in_array($lead->status, ['site_visit', 'negotiation', 'booked', 'closed_won'])) {
                SiteVisit::create([
                    'lead_id' => $lead->id,
                    'property_id' => $property->id,
                    'agent_id' => $lead->agent_id,
                    'visit_date' => now()->subDays(rand(1, 30)),
                    'status' => 'completed',
                    'feedback' => 'Client visited sample flat.',
                ]);
            }

            if (in_array($lead->status, ['booked', 'closed_won'])) {
                $totalAmount = $unit->price;
                $booking = Booking::create([
                    'lead_id' => $lead->id,
                    'property_id' => $property->id,
                    'unit_id' => $unit->id,
                    'agent_id' => $lead->agent_id,
                    'total_amount' => $totalAmount,
                    'paid_amount' => 0,
                    'booking_date' => now()->subDays(rand(10, 60)),
                    'status' => 'confirmed',
                ]);

                $milestones = [
                    ['Booking Token', 0.10, 'paid', now()->subDays(45)],
                    ['Construction - Slab', 0.20, 'paid', now()->subDays(20)],
                    ['Construction - Finishing', 0.15, 'pending', now()->addDays(5)],
                    ['Possession', 0.55, 'pending', now()->addDays(90)],
                ];

                foreach ($milestones as [$label, $pct, $payStatus, $date]) {
                    $amount = round($totalAmount * $pct, 2);
                    Payment::create([
                        'booking_id' => $booking->id,
                        'milestone' => $label,
                        'amount' => $amount,
                        'due_date' => $date,
                        'paid_date' => $payStatus === 'paid' ? $date : null,
                        'status' => $payStatus,
                        'payment_method' => $payStatus === 'paid' ? ['NEFT', 'UPI', 'cheque'][rand(0, 2)] : null,
                        'transaction_id' => $payStatus === 'paid' ? 'TXN' . strtoupper(uniqid()) : null,
                    ]);
                }

                $booking->syncPaidAmount();

                Commission::create([
                    'agent_id' => $lead->agent_id,
                    'booking_id' => $booking->id,
                    'percentage' => $mainAgent->commission_rate,
                    'amount' => round($totalAmount * ($mainAgent->commission_rate / 100), 2),
                    'status' => $i % 2 === 0 ? 'pending' : 'paid',
                    'paid_date' => $i % 2 === 0 ? null : now()->subDays(5),
                ]);

                if ($isCustomerLead) {
                    $customerLead = $lead;
                    $customerBooking = $booking;
                }
            }
        }

        echo "Seed complete!\n";
        echo "Builder: builder@demo.com / password\n";
        echo "Agent: agent@demo.com / password\n";
        echo "Customer: customer@demo.com / password\n";
        if ($customerBooking) {
            echo "Customer booking: {$customerBooking->booking_number} (paid: ₹" . number_format($customerBooking->paid_amount, 0) . ")\n";
        }
    }
}
