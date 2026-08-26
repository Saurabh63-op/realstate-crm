<?php
namespace App\Http\Controllers\Builder;
use App\Http\Controllers\Controller;
use App\Models\{Booking, User, Property, Lead};

class ReportController extends Controller {
    public function index() {
        $sales = Booking::select('booking_date', 'total_amount')
            ->orderBy('booking_date', 'desc')
            ->get()
            ->groupBy(function($booking) {
                return $booking->booking_date ? $booking->booking_date->format('Y-m') : 'N/A';
            })
            ->take(12)
            ->map(function($group, $month) {
                return (object) [
                    'month' => $month,
                    'deals' => $group->count(),
                    'revenue' => $group->sum('total_amount')
                ];
            })
            ->values();
        $agentPerf = User::where('role','agent')->withCount('leads','bookings')->withSum('bookings','total_amount')->get();
        $propertyInquiry = Property::withCount('leads','bookings')->orderByDesc('leads_count')->limit(10)->get();
        return view('builder.reports.index', compact('sales','agentPerf','propertyInquiry'));
    }
}
