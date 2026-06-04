<?php
namespace App\Http\Controllers\Builder;
use App\Http\Controllers\Controller;
use App\Models\{Lead, User, Activity};
use Illuminate\Http\Request;

class LeadController extends Controller {
    public function index(Request $r) {
        $q = Lead::with('agent','property');
        if ($s=$r->get('search')) $q->where(fn($x)=>$x->where('client_name','like',"%$s%")->orWhere('client_phone','like',"%$s%"));
        if ($st=$r->get('status')) $q->where('status',$st);
        if ($a=$r->get('agent')) $q->where('agent_id',$a);
        return view('builder.leads.index', [
            'leads'=>$q->latest()->paginate(20),
            'agents'=>User::where('role','agent')->get(),
        ]);
    }
    public function show(Lead $lead) {
        $lead->load('agent','property','unit','followups','siteVisits','booking','documents','activities.user');
        return view('builder.leads.show', compact('lead'));
    }
    public function assign(Request $r, Lead $lead) {
        $r->validate(['agent_id'=>'required|exists:users,id']);
        $lead->update(['agent_id'=>$r->agent_id]);
        Activity::log($lead->id, 'lead_assigned', 'Assigned to '.User::find($r->agent_id)->name);
        return back()->with('success','Lead assigned.');
    }
    public function updateStatus(Request $r, Lead $lead) {
        $r->validate(['status'=>'required|in:new,contacted,site_visit,negotiation,booked,closed_won,closed_lost']);
        $lead->update(['status'=>$r->status]);
        Activity::log($lead->id, 'status_changed', 'Status changed to '.$r->status);
        return back()->with('success','Status updated.');
    }
}
