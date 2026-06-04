<?php
namespace App\Http\Controllers\Agent;
use App\Http\Controllers\Controller;
use App\Models\{Lead, Followup, Booking, Activity};

class DashboardController extends Controller {
    public function index() {
        $uid = auth()->id();
        $stats = [
            'leads' => Lead::where('agent_id',$uid)->count(),
            'today_followups' => Followup::where('agent_id',$uid)->whereDate('followup_date', today())->where('is_completed',false)->count(),
            'bookings' => Booking::where('agent_id',$uid)->count(),
            'revenue' => Booking::where('agent_id',$uid)->where('status','confirmed')->sum('paid_amount'),
        ];
        $todayFollowups = Followup::where('agent_id',$uid)->with('lead')->whereDate('followup_date', today())->get();
        $recentActivities = Activity::whereHas('lead', fn($q)=>$q->where('agent_id',$uid))->with('lead','user')->latest()->limit(10)->get();
        $pipeline = Lead::where('agent_id',$uid)->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c','status');
        return view('agent.dashboard', compact('stats','todayFollowups','recentActivities','pipeline'));
    }
}
