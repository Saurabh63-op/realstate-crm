@extends('layouts.agent')
@section('page_title', 'Legal & Documentation Hub')
@section('content')

<div class="animate-fade-in space-y-6">
    {{-- COMPLIANCE STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @php
            $doc_stats = [
                ['KYC Pending', $documents->where('type', 'kyc')->count(), 'bg-amber-50 text-amber-700', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ['Agreements', $documents->where('type', 'agreement')->count(), 'bg-blue-50 text-blue-700', 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z'],
                ['Registration', 12, 'bg-purple-50 text-purple-700', 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                ['Total Vault', count($documents), 'bg-teal-50 text-teal-700', 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4'],
            ];
        @endphp
        @foreach($doc_stats as $s)
            <div class="card p-5 border-0 shadow-sm bg-white flex items-center gap-4 hover:shadow-md transition-all">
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
        {{-- DOCUMENT LIST --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900">Recent Uploads</h3>
                <div class="flex gap-2">
                    <select class="text-xs border-gray-200 rounded-lg bg-gray-50 font-bold text-gray-600">
                        <option>All Types</option>
                        <option>KYC Only</option>
                        <option>Agreements</option>
                    </select>
                </div>
            </div>

            <div class="space-y-3">
                @forelse($documents as $d)
                    <div class="card p-4 bg-white shadow-sm border-0 hover:shadow-lg transition-all group">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-gray-50 flex flex-col items-center justify-center text-gray-400 group-hover:bg-teal-50 group-hover:text-teal-600 transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-gray-900 truncate max-w-[200px] sm:max-w-md">{{ $d->file_name }}</div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[10px] font-black uppercase text-gray-400">Owner:</span>
                                        <a href="/agent/leads/{{ $d->lead_id }}" class="text-[10px] font-black uppercase text-teal-600 hover:underline">{{ $d->lead->client_name ?? 'N/A' }}</a>
                                        <span class="text-[10px] text-gray-300">|</span>
                                        <span class="text-[10px] font-black uppercase text-amber-600">{{ $d->type }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="text-right hidden sm:block">
                                    <div class="text-[10px] font-bold text-gray-400 uppercase">Uploaded</div>
                                    <div class="text-xs font-black text-gray-900">{{ $d->created_at->diffForHumans() }}</div>
                                </div>
                                <a href="/storage/{{ $d->file_path }}" target="_blank" class="p-3 bg-gray-50 rounded-xl text-gray-400 hover:text-teal-600 hover:bg-teal-50 transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-20 text-center card bg-gray-50 border-dashed border-2">
                        <p class="text-gray-500 italic">No documents in the vault yet.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">{{ $documents->links() }}</div>
        </div>

        {{-- COMPLIANCE SIDEBAR --}}
        <div class="space-y-6">
            <div class="card p-6 bg-white shadow-sm border-t-4 border-teal-600">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6 flex items-center justify-between">
                    Registration Tracker
                    <span class="p-1 bg-teal-50 text-teal-600 rounded text-[8px] font-black uppercase">Live</span>
                </h3>
                <div class="space-y-6 relative">
                    <div class="absolute left-2.5 top-2 bottom-2 w-0.5 bg-gray-100"></div>
                    @php
                        $stages = [
                            ['Drafting Agreement', 'Completed', 'bg-teal-500'],
                            ['Stamping & Notary', 'In Progress', 'bg-teal-500'],
                            ['Execution/Signatures', 'Pending', 'bg-gray-200'],
                            ['Final Registration', 'Pending', 'bg-gray-200'],
                        ];
                    @endphp
                    @foreach($stages as $s)
                        <div class="relative flex items-center gap-6 group">
                            <div class="z-10 w-5 h-5 rounded-full {{ $s[2] }} border-4 border-white shadow-sm transition-transform group-hover:scale-125"></div>
                            <div class="flex-1">
                                <div class="text-[10px] font-bold {{ $s[1] === 'Completed' ? 'text-teal-600' : ($s[1] === 'In Progress' ? 'text-amber-600' : 'text-gray-400') }} uppercase tracking-tighter">{{ $s[1] }}</div>
                                <div class="text-sm font-black text-gray-900">{{ $s[0] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="mt-8 w-full py-3 bg-gray-900 text-white rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-black transition-all shadow-xl shadow-gray-200">Generate New Draft</button>
            </div>

            <div class="card p-6 bg-white shadow-sm">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6">KYC Checklist</h3>
                <div class="space-y-3">
                    @php
                        $kyc = [
                            ['PAN Card', true],
                            ['Aadhaar Card', true],
                            ['Passport Photo', false],
                            ['Address Proof', true],
                        ];
                    @endphp
                    @foreach($kyc as $k)
                        <div class="flex items-center justify-between p-3 rounded-xl {{ $k[1] ? 'bg-green-50/50' : 'bg-red-50/50' }} border {{ $k[1] ? 'border-green-100' : 'border-red-100' }}">
                            <span class="text-xs font-bold text-gray-700">{{ $k[0] }}</span>
                            @if($k[1])
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            @else
                                <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                            @endif
                        </div>
                    @endforeach
                </div>
                <p class="mt-4 text-[10px] text-gray-400 italic text-center">Verify all originals before registration.</p>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
    .badge { padding: 4px 12px; border-radius: 9999px; font-weight: 700; font-size: 10px; }
</style>

@endsection
