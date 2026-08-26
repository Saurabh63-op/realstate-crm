<?php
namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Activity;
use App\Models\Followup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller {
    public function index(Request $request) {
        $query = Lead::with(['property', 'agent'])->where('agent_id', auth()->id());

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('client_name', 'like', "%{$request->search}%")
                  ->orWhere('client_phone', 'like', "%{$request->search}%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $leads = $query->latest()->paginate(9);

        // Stats for Dashboard
        $stats = [
            'total' => Lead::where('agent_id', auth()->id())->count(),
            'new' => Lead::where('agent_id', auth()->id())->where('status', 'new')->count(),
            'negotiation' => Lead::where('agent_id', auth()->id())->where('status', 'negotiation')->count(),
            'booked' => Lead::where('agent_id', auth()->id())->whereIn('status', ['booked', 'closed_won'])->count(),
        ];

        // Chart Data: Status Distribution
        $statusChart = Lead::where('agent_id', auth()->id())
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // Upcoming Reminders (Follow-ups)
        $reminders = Followup::whereHas('lead', function($q) {
                $q->where('agent_id', auth()->id());
            })
            ->where('is_completed', false)
            ->where('followup_date', '>=', now())
            ->orderBy('followup_date', 'asc')
            ->limit(5)
            ->get();

        return view('agent.leads.index', compact('leads', 'stats', 'statusChart', 'reminders'));
    }

    public function create() {
        $properties = Property::all();
        return view('agent.leads.create', compact('properties'));
    }

    public function store(Request $request) {
        $r = $request->validate([
            'client_name' => 'required',
            'client_phone' => 'required',
            'property_id' => 'required|exists:properties,id',
            'source' => 'required'
        ]);

        Lead::create(array_merge($r, [
            'agent_id' => auth()->id(),
            'status' => 'new'
        ]));

        return redirect()->route('agent.leads.index')->with('success', 'Lead captured successfully!');
    }

    public function show(Lead $lead) {
        abort_unless($lead->agent_id === auth()->id(), 403);
        $lead->load(['property', 'unit', 'followups' => function($q) {
            $q->latest();
        }]);
        $properties = Property::all();
        return view('agent.leads.show', compact('lead', 'properties'));
    }

    public function update(Request $request, Lead $lead) {
        abort_unless($lead->agent_id === auth()->id(), 403);

        $request->validate([
            'status' => 'required|in:new,contacted,site_visit,negotiation,booked,closed_won,closed_lost',
            'requirements' => 'nullable|string',
        ]);

        $oldStatus = $lead->status;
        $lead->update([
            'status' => $request->status,
            'requirements' => $request->requirements,
        ]);

        if ($oldStatus !== $request->status) {
            Activity::log($lead->id, 'status_changed', 'Status changed to ' . $request->status);
        }

        return back()->with('success', 'Lead updated successfully.');
    }
}
