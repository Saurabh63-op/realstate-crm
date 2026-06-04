<?php
namespace App\Http\Controllers\Agent;
use App\Http\Controllers\Controller;
use App\Models\{Lead, Booking, Commission};

class PerformanceController extends Controller {
    public function index() {
        $uid = auth()->id();
        $stats = [
            'leads' => Lead::where('agent_id',$uid)->count(),
            'won' => Lead::where('agent_id',$uid)->whereIn('status',['booked','closed_won'])->count(),
            'revenue' => Booking::where('agent_id',$uid)->sum('total_amount'),
            'commission_pending' => Commission::where('agent_id',$uid)->where('status','pending')->sum('amount'),
            'commission_paid' => Commission::where('agent_id',$uid)->where('status','paid')->sum('amount'),
        ];
        $commissions = Commission::where('agent_id',$uid)->with('booking.lead')->latest()->limit(10)->get();
        return view('agent.performance.index', compact('stats','commissions'));
    }
}
