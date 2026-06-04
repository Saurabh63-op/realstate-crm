<?php
namespace App\Http\Controllers\Agent;
use App\Http\Controllers\Controller;
use App\Models\{SiteVisit, Lead, Activity};
use Illuminate\Http\Request;

class SiteVisitController extends Controller {
    public function index() {
        $visits = SiteVisit::where('agent_id',auth()->id())->with('lead','property')->orderBy('visit_date','desc')->paginate(15);
        return view('agent.site_visits.index', compact('visits'));
    }
    public function store(Request $r) {
        $d = $r->validate([
            'lead_id'=>'required|exists:leads,id',
            'property_id'=>'required|exists:properties,id',
            'visit_date'=>'required|date',
        ]);
        $d['agent_id'] = auth()->id();
        $d['status'] = 'scheduled';
        SiteVisit::create($d);
        Activity::log($d['lead_id'],'site_visit_scheduled','Visit on '.$d['visit_date']);
        return back()->with('success','Visit scheduled.');
    }
    public function complete(Request $r, SiteVisit $siteVisit) {
        abort_unless($siteVisit->agent_id === auth()->id(), 403);
        $siteVisit->update(['status'=>'completed','feedback'=>$r->feedback]);
        Activity::log($siteVisit->lead_id,'site_visit_completed','Visit completed');
        return back()->with('success','Updated.');
    }
}
