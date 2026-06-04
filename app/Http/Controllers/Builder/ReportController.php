<?php
namespace App\Http\Controllers\Builder;
use App\Http\Controllers\Controller;
use App\Models\{Booking, User, Property, Lead};

class ReportController extends Controller {
    public function index() {
        $sales = Booking::selectRaw("DATE_FORMAT(booking_date, '%Y-%m') as month, count(*) as deals, sum(total_amount) as revenue")
            ->groupBy('month')->orderBy('month','desc')->limit(12)->get();
        $agentPerf = User::where('role','agent')->withCount('leads','bookings')->withSum('bookings','total_amount')->get();
        $propertyInquiry = Property::withCount('leads','bookings')->orderByDesc('leads_count')->limit(10)->get();
        return view('builder.reports.index', compact('sales','agentPerf','propertyInquiry'));
    }
}
