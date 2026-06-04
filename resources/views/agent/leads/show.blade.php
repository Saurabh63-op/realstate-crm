@extends('layouts.agent')
@section('page_title', 'Lead Profile')
@section('content')

<div class="animate-fade-in space-y-6">
    {{-- Top Profile Header --}}
    <div class="card p-8 bg-white shadow-xl relative overflow-hidden border-0">
        <div class="absolute top-0 right-0 p-8 opacity-5">
            <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
        </div>
        
        <div class="flex flex-col md:flex-row items-center gap-8 relative z-10">
            <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-teal-500 to-teal-700 text-white flex items-center justify-center text-4xl font-black shadow-2xl">
                {{ $lead->clientInitials() }}
            </div>
            <div class="flex-1 text-center md:text-left">
                <div class="flex flex-col md:flex-row md:items-center gap-3 mb-2">
                    <h2 class="text-3xl font-black text-gray-900">{{ $lead->client_name }}</h2>
                    <span class="badge {{ $lead->statusBadge() }} !py-1 !px-3 !text-xs uppercase tracking-widest">{{ str_replace('_',' ',$lead->status) }}</span>
                </div>
                <div class="flex flex-wrap justify-center md:justify-start gap-4 text-sm text-gray-500 font-medium">
                    <div class="flex items-center gap-1.5"><svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>{{ $lead->client_phone }}</div>
                    <div class="flex items-center gap-1.5"><svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>{{ $lead->client_email }}</div>
                    <div class="flex items-center gap-1.5"><svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>{{ $lead->property->name ?? 'Interested in All' }}</div>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="tel:{{ $lead->client_phone }}" class="p-4 rounded-2xl bg-teal-50 text-teal-600 hover:bg-teal-600 hover:text-white transition-all shadow-sm"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></a>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$lead->client_phone) }}" target="_blank" class="p-4 rounded-2xl bg-green-50 text-green-600 hover:bg-green-600 hover:text-white transition-all shadow-sm"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.143c1.589.943 3.239 1.441 4.937 1.441 5.332 0 9.671-4.34 9.673-9.673 0-2.584-1.005-5.012-2.831-6.838-1.827-1.826-4.253-2.83-6.838-2.83-5.333 0-9.672 4.34-9.673 9.672.001 2.036.536 4.023 1.554 5.76l-.995 3.638 3.72-.976zm10.3-6.366c.328.164.545.243.585.31s.04.423-.125.889c-.165.467-.962.914-1.316.973-.355.059-.705.074-2.148-.485-1.443-.559-2.37-2.072-2.438-2.164-.067-.091-.548-.732-.548-1.41 0-.679.355-1.013.481-1.149.127-.135.276-.169.369-.169h.262c.093 0 .232-.035.362.277.132.312.457 1.112.497 1.193.041.082.068.176.013.284-.054.108-.082.176-.164.271-.082.095-.172.21-.247.284-.082.081-.168.17-.072.335.096.165.425.7.912 1.135.625.558 1.152.731 1.316.813.164.081.259.068.355-.041.095-.108.41-.479.52-.643.109-.164.218-.135.363-.081z"/></svg></a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Timeline & Details --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Lead Info Grid --}}
            <div class="card p-6 bg-white shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Source</div>
                    <div class="font-bold text-gray-900 capitalize">{{ str_replace('_',' ',$lead->source) }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Budget Range</div>
                    <div class="font-bold text-teal-600">₹{{ number_format(($lead->budget_min??0)/100000,1) }}L - ₹{{ number_format(($lead->budget_max??0)/100000,1) }}L</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Inquiry Date</div>
                    <div class="font-bold text-gray-900">{{ $lead->created_at->format('d M, Y') }}</div>
                </div>
                @if($lead->requirements)
                <div class="sm:col-span-3 pt-4 border-t border-gray-50">
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Requirements</div>
                    <div class="p-4 bg-gray-50 rounded-2xl text-sm text-gray-600 leading-relaxed italic">"{{ $lead->requirements }}"</div>
                </div>
                @endif
            </div>

            {{-- Timeline --}}
            <div class="card p-6 bg-white shadow-sm">
                <h3 class="font-bold text-gray-900 mb-6 flex items-center justify-between">
                    Activity Timeline
                    <span class="text-[10px] font-bold text-gray-400 uppercase">{{ count($lead->activities) }} Events</span>
                </h3>
                <div class="space-y-8 relative">
                    <div class="absolute left-4 top-2 bottom-2 w-0.5 bg-gray-100"></div>
                    @forelse($lead->activities as $act)
                        <div class="relative flex gap-6">
                            <div class="z-10 w-8 h-8 rounded-full bg-white border-2 border-teal-500 flex flex-shrink-0 items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-teal-500"></div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-1">
                                    <div class="text-sm font-black text-gray-900">{{ $act->action }}</div>
                                    <div class="text-[10px] font-bold text-gray-400">{{ $act->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="text-xs text-gray-500 leading-relaxed">{{ $act->description }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 text-gray-400 italic text-sm">No activity recorded yet.</div>
                    @endforelse
                </div>
            </div>

            {{-- Documents Section --}}
            <div class="card p-6 bg-white shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-bold text-gray-900">Documents & KYC</h3>
                    <button type="button" onclick="document.getElementById('docModal').classList.remove('hidden'); document.getElementById('docModal').classList.add('flex');" class="text-xs font-bold text-teal-600 hover:underline uppercase tracking-widest">+ Upload New</button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($lead->documents as $d)
                        <div class="flex items-center gap-3 p-3 rounded-2xl bg-gray-50 border border-gray-100 group">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-teal-600 shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-bold text-gray-900 truncate">{{ $d->file_name }}</div>
                                <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $d->type }}</div>
                            </div>
                            <a href="/storage/{{ $d->file_path }}" target="_blank" class="p-2 opacity-0 group-hover:opacity-100 transition-opacity text-teal-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg></a>
                        </div>
                    @empty
                        <div class="col-span-full py-10 text-center text-xs text-gray-400 italic">No documents uploaded.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right: Actions --}}
        <div class="space-y-6">
            {{-- Update Status --}}
            <div class="card p-6 bg-white shadow-sm border-t-4 border-teal-600">
                <h4 class="font-black text-gray-900 text-sm mb-4 uppercase tracking-widest">Update Pipeline Status</h4>
                <form method="POST" action="/agent/leads/{{ $lead->id }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase mb-1 block">Current Stage</label>
                        <select name="status" class="form-input w-full">
                            @foreach(['new','contacted','site_visit','negotiation','booked','closed_won','closed_lost'] as $s)
                                <option value="{{ $s }}" @selected($lead->status===$s)>{{ strtoupper(str_replace('_',' ',$s)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase mb-1 block">Update Requirements</label>
                        <textarea name="requirements" rows="3" class="form-input w-full text-sm" placeholder="Add specific requirements...">{{ $lead->requirements }}</textarea>
                    </div>
                    <button class="btn btn-agent w-full py-3 shadow-teal-100 shadow-xl">Update Lead</button>
                </form>
            </div>

            {{-- Schedule Follow-up --}}
            <div class="card p-6 bg-white shadow-sm border-t-4 border-amber-500">
                <h4 class="font-black text-gray-900 text-sm mb-4 uppercase tracking-widest">Schedule Follow-up</h4>
                <form method="POST" action="/agent/followups" class="space-y-3">
                    @csrf
                    <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                    <input type="datetime-local" name="followup_date" class="form-input w-full" required>
                    <select name="type" class="form-input w-full">
                        <option value="call">📞 Phone Call</option>
                        <option value="meeting">🤝 Face-to-Face Meeting</option>
                        <option value="whatsapp">💬 WhatsApp Message</option>
                        <option value="email">📧 Email</option>
                    </select>
                    <textarea name="note" placeholder="What to discuss?" class="form-input w-full text-sm" rows="2"></textarea>
                    <button class="btn btn-agent w-full py-3 !bg-amber-600 hover:!bg-amber-700 shadow-amber-100 shadow-xl">Schedule Task</button>
                </form>
            </div>
            
            {{-- Site Visit --}}
            <div class="card p-6 bg-white shadow-sm border-t-4 border-blue-600">
                <h4 class="font-black text-gray-900 text-sm mb-4 uppercase tracking-widest">Book Site Visit</h4>
                <form method="POST" action="/agent/site-visits" class="space-y-3">
                    @csrf
                    <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                    <select name="property_id" class="form-input w-full" required>
                        @foreach($properties as $p)<option value="{{ $p->id }}" @selected($lead->property_id==$p->id)>{{ $p->name }}</option>@endforeach
                    </select>
                    <input type="datetime-local" name="visit_date" class="form-input w-full" required>
                    <button class="btn btn-agent w-full py-3 !bg-blue-600 hover:!bg-blue-700 shadow-blue-100 shadow-xl">Confirm Visit</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Document Upload Modal --}}
<div id="docModal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md animate-fade-in">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-900">Upload Document</h3>
            <button type="button" onclick="document.getElementById('docModal').classList.add('hidden'); document.getElementById('docModal').classList.remove('flex');" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <form method="POST" action="/agent/documents" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="lead_id" value="{{ $lead->id }}">
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase mb-1 block">Document Type</label>
                <select name="type" class="form-input w-full">
                    @foreach(['kyc','agreement','noc','payment_receipt','other'] as $t)
                        <option value="{{ $t }}">{{ strtoupper($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase mb-1 block">Select File</label>
                <input type="file" name="file" class="form-input w-full" required>
            </div>
            <button class="btn btn-agent w-full py-3">Upload Now</button>
        </form>
    </div>
</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
    .form-input { border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 0.625rem 0.875rem; font-size: 0.875rem; transition: all 0.2s; }
    .form-input:focus { border-color: #14b8a6; ring: 4px rgba(20, 184, 166, 0.1); outline: none; }
    .badge { padding: 4px 12px; border-radius: 9999px; font-weight: 700; font-size: 10px; }
</style>

@endsection
