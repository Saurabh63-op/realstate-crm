<?php
namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;

class DealController extends Controller {
    public function index() {
        $bookings = Booking::where('agent_id', auth()->id())
            ->with('lead', 'property', 'unit', 'payments')
            ->latest()
            ->paginate(15);

        $upcomingDues = Payment::whereHas('booking', function ($q) {
                $q->where('agent_id', auth()->id());
            })
            ->where('status', '!=', 'paid')
            ->whereBetween('due_date', [now()->startOfDay(), now()->addDays(7)->endOfDay()])
            ->with(['booking.lead', 'booking.property'])
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        $thisMonthCollection = Payment::whereHas('booking', fn ($q) => $q->where('agent_id', auth()->id()))
            ->where('status', 'paid')
            ->whereMonth('paid_date', now()->month)
            ->whereYear('paid_date', now()->year)
            ->sum('amount');

        $lastMonthCollection = Payment::whereHas('booking', fn ($q) => $q->where('agent_id', auth()->id()))
            ->where('status', 'paid')
            ->whereMonth('paid_date', now()->subMonth()->month)
            ->whereYear('paid_date', now()->subMonth()->year)
            ->sum('amount');

        $collectionGrowth = $lastMonthCollection > 0
            ? round((($thisMonthCollection - $lastMonthCollection) / $lastMonthCollection) * 100)
            : ($thisMonthCollection > 0 ? 100 : 0);

        $weeklyCollections = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $weeklyCollections[] = (float) Payment::whereHas('booking', fn ($q) => $q->where('agent_id', auth()->id()))
                ->where('status', 'paid')
                ->whereDate('paid_date', $day)
                ->sum('amount') / 100000;
        }

        return view('agent.deals.index', compact(
            'bookings',
            'upcomingDues',
            'thisMonthCollection',
            'collectionGrowth',
            'weeklyCollections'
        ));
    }

    public function show(Booking $booking) {
        abort_unless($booking->agent_id === auth()->id(), 403);
        $booking->load('lead','property','unit','payments','documents');
        return view('agent.deals.show', compact('booking'));
    }
}
