<?php
namespace App\Http\Controllers\Agent;
use App\Http\Controllers\Controller;
use App\Models\{Followup, Lead, Activity};
use Illuminate\Http\Request;

class FollowupController extends Controller {
    public function index() {
        $followups = Followup::where('agent_id',auth()->id())->with('lead')->orderBy('followup_date','desc')->paginate(20);
        return view('agent.followups.index', compact('followups'));
    }
    public function store(Request $r) {
        $d = $r->validate([
            'lead_id'=>'required|exists:leads,id',
            'followup_date'=>'required|date',
            'type'=>'required|in:call,meeting,whatsapp,email,other',
            'note'=>'nullable|string',
        ]);
        $d['agent_id'] = auth()->id();
        Followup::create($d);
        Activity::log($d['lead_id'],'followup_added','Follow-up scheduled: '.$d['type']);
        return back()->with('success','Follow-up added.');
    }
    public function complete(Followup $followup) {
        abort_unless($followup->agent_id === auth()->id(), 403);
        $followup->update(['is_completed'=>true]);
        Activity::log($followup->lead_id,'followup_completed','Follow-up marked complete');
        return back()->with('success','Completed.');
    }
}
