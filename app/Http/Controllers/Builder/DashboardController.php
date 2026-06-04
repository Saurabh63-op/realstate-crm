<?php
namespace App\Http\Controllers\Builder;
use App\Http\Controllers\Controller;
use App\Models\{Lead, SiteVisit, Booking, Property, User, Followup, Payment};

class DashboardController extends Controller {
    public function index() {
        $stats = [
            'leads' => Lead::count(),
            'visits' => SiteVisit::count(),
            'bookings' => Booking::count(),
            'revenue' => Booking::where('status','confirmed')->sum('paid_amount'),
            'properties' => Property::count(),
            'agents' => User::where('role','agent')->count(),
        ];
        $pipeline = Lead::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c','status');
        $recentLeads = Lead::with(['agent','property'])->latest()->limit(8)->get();
        $todayFollowups = Followup::with('lead')->whereDate('followup_date', today())->where('is_completed', false)->get();
        $agents = User::where('role','agent')->withCount('leads')->orderByDesc('leads_count')->limit(5)->get();
        $overduePayments = Payment::where('status','overdue')->orWhere(function($q){$q->where('status','pending')->whereDate('due_date','<',today());})->count();
        $totalLeads = max(Lead::count(), 1);
        return view('builder.dashboard', compact('stats','pipeline','recentLeads','todayFollowups','agents','overduePayments', 'totalLeads'));
    }
}
