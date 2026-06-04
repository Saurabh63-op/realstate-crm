<?php
namespace App\Http\Controllers\Agent;
use App\Http\Controllers\Controller;
use App\Models\Booking;

class DealController extends Controller {
    public function index() {
        $bookings = Booking::where('agent_id',auth()->id())->with('lead','property','unit','payments')->latest()->paginate(15);
        return view('agent.deals.index', compact('bookings'));
    }
    public function show(Booking $booking) {
        abort_unless($booking->agent_id === auth()->id(), 403);
        $booking->load('lead','property','unit','payments','documents');
        return view('agent.deals.show', compact('booking'));
    }
}
