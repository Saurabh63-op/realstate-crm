<?php
namespace App\Http\Controllers\Agent;
use App\Http\Controllers\Controller;
use App\Models\{Document, Lead};
use Illuminate\Http\Request;

class DocumentController extends Controller {
    public function index() {
        $documents = Document::whereHas('lead', fn($q)=>$q->where('agent_id',auth()->id()))->with('lead')->latest()->paginate(20);
        return view('agent.documents.index', compact('documents'));
    }
    public function store(Request $r) {
        $d = $r->validate([
            'lead_id'=>'required|exists:leads,id',
            'type'=>'required|in:kyc,agreement,noc,payment_receipt,other',
            'file'=>'required|file|max:10240',
        ]);
        $path = $r->file('file')->store('documents','public');
        Document::create([
            'lead_id'=>$d['lead_id'],
            'type'=>$d['type'],
            'file_name'=>$r->file('file')->getClientOriginalName(),
            'file_path'=>$path,
            'uploaded_by'=>auth()->id(),
        ]);
        return back()->with('success','Document uploaded.');
    }
}
