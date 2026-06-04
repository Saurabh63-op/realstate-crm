<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller {
    public function index() {
        // For demo, we'll find a booking associated with the user's email
        $booking = Booking::whereHas('lead', function($q) {
            $q->where('client_email', auth()->user()->email);
        })->with(['property', 'unit', 'payments' => function($q) {
            $q->where('status', 'paid')->latest();
        }])->first();

        return view('customer.dashboard', compact('booking'));
    }

    public function ledger() {
        $booking = Booking::whereHas('lead', function($q) {
            $q->where('client_email', auth()->user()->email);
        })->with(['property', 'unit', 'payments' => function($q) {
            $q->where('status', 'paid')->orderBy('paid_date', 'asc');
        }])->first();

        return view('customer.ledger', compact('booking'));
    }
}
