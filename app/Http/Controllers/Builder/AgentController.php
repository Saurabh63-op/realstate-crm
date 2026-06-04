<?php
namespace App\Http\Controllers\Builder;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller {
    public function index() {
        $agents = User::where('role','agent')->withCount('leads','bookings')->paginate(15);
        return view('builder.agents.index', compact('agents'));
    }
    public function create() { return view('builder.agents.create'); }
    public function store(Request $r) {
        $d = $r->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'phone'=>'nullable|string',
            'password'=>'required|min:6',
            'commission_rate'=>'required|numeric|min:0|max:100',
        ]);
        $d['password'] = Hash::make($d['password']);
        $d['role'] = 'agent';
        User::create($d);
        return redirect('/builder/agents')->with('success','Agent added.');
    }
    public function edit(User $agent) { return view('builder.agents.edit', compact('agent')); }
    public function update(Request $r, User $agent) {
        $d = $r->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email,'.$agent->id,
            'phone'=>'nullable|string',
            'commission_rate'=>'required|numeric|min:0|max:100',
            'is_active'=>'boolean',
        ]);
        $d['is_active'] = $r->boolean('is_active');
        $agent->update($d);
        return redirect('/builder/agents')->with('success','Updated.');
    }
    public function destroy(User $agent) { $agent->delete(); return back()->with('success','Removed.'); }
}
