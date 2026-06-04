@extends('layouts.agent')
@section('page_title', 'Site Visit Manager')
@section('content')

<div class="animate-fade-in space-y-6">
    {{-- VISIT STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @php
            $visit_stats = [
                ['Today Visits', $visits->where('visit_date', '>=', now()->startOfDay())->where('visit_date', '<=', now()->endOfDay())->count(), 'bg-blue-50 text-blue-700', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['Pending Feedback', $visits->where('status', 'scheduled')->where('visit_date', '<', now())->count(), 'bg-amber-50 text-amber-700', 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z'],
                ['Completed', $visits->where('status', 'completed')->count(), 'bg-green-50 text-green-700', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['Cancelled', $visits->where('status', 'cancelled')->count(), 'bg-red-50 text-red-700', 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
        @endphp
        @foreach($visit_stats as $s)
            <div class="card p-5 border-0 shadow-sm bg-white flex items-center gap-4 group hover:shadow-md transition-all">
                <div class="w-12 h-12 rounded-2xl {{ $s[2] }} flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s[3] }}"/></svg>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $s[0] }}</div>
                    <div class="text-2xl font-black text-gray-900">{{ $s[1] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- VISIT LOG --}}
        <div class="lg:col-span-2 space-y-4">
            <h3 class="text-lg font-bold text-gray-900">Scheduled Visits</h3>
            @forelse($visits as $v)
                <div class="card p-0 bg-white shadow-sm border-0 hover:shadow-lg transition-all overflow-hidden group">
                    <div class="grid grid-cols-1 sm:grid-cols-4">
                        <div class="p-6 bg-gray-50 border-r border-gray-100 flex flex-col items-center justify-center text-center">
                            <div class="w-14 h-14 rounded-2xl bg-white shadow-sm flex flex-col items-center justify-center text-teal-600 mb-2">
                                <span class="text-[10px] font-bold uppercase leading-none">{{ $v->visit_date->format('M') }}</span>
                                <span class="text-xl font-black leading-none mt-1">{{ $v->visit_date->format('d') }}</span>
                            </div>
                            <div class="text-[10px] font-bold text-gray-400 uppercase">{{ $v->visit_date->format('h:i A') }}</div>
                        </div>
                        <div class="p-6 sm:col-span-3">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h4 class="text-lg font-black text-gray-900">
                                        <a href="/agent/leads/{{ $v->lead_id }}" class="hover:text-teal-600 transition-colors">{{ $v->lead->client_name ?? 'Client' }}</a>
                                    </h4>
                                    <p class="text-xs text-gray-500 font-medium">Visiting: {{ $v->property->name ?? 'N/A' }}</p>
                                </div>
                                <span class="badge {{ $v->status === 'completed' ? 'bg-green-100 text-green-700' : ($v->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }} !rounded-md text-[10px] uppercase font-bold">
                                    {{ $v->status }}
                                </span>
                            </div>

                            <div class="flex flex-wrap gap-4 mb-6">
                                <div class="flex items-center gap-2 px-3 py-1.5 bg-gray-50 rounded-xl text-[10px] font-bold text-gray-500">
                                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                    DIGITAL PASS SENT
                                </div>
                                <div class="flex items-center gap-2 px-3 py-1.5 bg-gray-50 rounded-xl text-[10px] font-bold text-gray-500">
                                    <svg class="w-3.5 h-3.5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h8a1 1 0 001-1zM13 16a2 2 0 012 2v1a2 2 0 01-2 2H5a2 2 0 01-2-2v-1a2 2 0 012-2m10-4l3 3m0 0l3-3m-3 3V4"/></svg>
                                    CAB: SELF-DRIVE
                                </div>
                            </div>

                            @if($v->status === 'scheduled')
                                <div class="pt-4 border-t border-gray-50">
                                    <form method="POST" action="/agent/site-visits/{{ $v->id }}/complete" class="flex flex-col sm:flex-row gap-2">
                                        @csrf
                                        <input name="feedback" placeholder="What was the client's response?" class="form-input flex-1 text-sm" required>
                                        <button class="btn btn-agent px-6 whitespace-nowrap">Mark as Done</button>
                                    </form>
                                </div>
                            @elseif($v->feedback)
                                <div class="pt-4 border-t border-gray-50">
                                    <div class="text-[10px] font-bold text-gray-400 uppercase mb-1">Feedback Tracking</div>
                                    <div class="text-sm text-gray-600 italic">"{{ $v->feedback }}"</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center card bg-gray-50 border-dashed border-2">
                    <p class="text-gray-500 italic">No site visits scheduled yet.</p>
                </div>
            @endforelse
            <div class="mt-4">{{ $visits->links() }}</div>
        </div>

        {{-- VISITOR PASS MOCK & LOGISTICS --}}
        <div class="space-y-6">
            <div class="card p-0 bg-gradient-to-br from-gray-900 to-black text-white shadow-2xl relative overflow-hidden">
                <div class="absolute -right-4 -top-4 opacity-20">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/></svg>
                </div>
                <div class="p-6 border-b border-white/10">
                    <div class="flex justify-between items-center mb-6">
                        <div class="text-[10px] font-bold uppercase tracking-widest text-teal-400">Visitor Digital Pass</div>
                        <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center font-black text-[10px]">RC</div>
                    </div>
                    <div class="text-center py-4">
                        <div class="w-32 h-32 bg-white p-2 rounded-2xl mx-auto mb-4">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=VISITOR_PASS_SAMPLE" class="w-full h-full grayscale" alt="QR">
                        </div>
                        <h4 class="text-lg font-black tracking-tight">Rohan Gupta</h4>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">Skyline Heights · Tower A</p>
                    </div>
                </div>
                <div class="p-6 bg-white/5 text-center">
                    <div class="text-[10px] font-bold text-gray-500 uppercase mb-1">Valid for Today Only</div>
                    <div class="text-xs font-bold">Show at Entry Gate</div>
                </div>
            </div>

            <div class="card p-6 bg-white shadow-sm">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6 flex items-center justify-between">
                    Transport Requests
                    <span class="p-1 bg-blue-50 text-blue-600 rounded text-[8px] font-black uppercase">Admin</span>
                </h3>
                <div class="space-y-4">
                    <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 flex flex-col gap-2">
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-black text-blue-600 uppercase">Pickup @ 10 AM</span>
                            <span class="px-2 py-0.5 bg-amber-100 text-amber-700 rounded-full text-[8px] font-bold">PENDING</span>
                        </div>
                        <div class="text-sm font-bold text-gray-900">Arjun Verma</div>
                        <div class="text-[10px] text-gray-400 font-medium italic">"Pickup from MG Road Metro"</div>
                    </div>
                    <button class="w-full py-3 border-2 border-dashed border-gray-100 rounded-xl text-xs font-bold text-gray-400 hover:border-teal-200 hover:text-teal-600 transition-all uppercase tracking-widest">New Transport Request</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
    .form-input { border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 0.625rem 0.875rem; font-size: 0.875rem; transition: all 0.2s; }
    .badge { padding: 4px 12px; border-radius: 9999px; font-weight: 700; font-size: 10px; }
</style>

@endsection
