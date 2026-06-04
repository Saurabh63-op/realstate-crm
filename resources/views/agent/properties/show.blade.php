@extends('layouts.agent')
@section('page_title', 'Property Intelligence')
@section('content')

<div class="animate-fade-in space-y-12">
    {{-- HIGH-TECH AGENT BANNER --}}
    <div class="relative rounded-[4rem] overflow-hidden bg-slate-900 h-[450px] shadow-2xl group border border-white/5">
        @if($property->featuredImage)
            <img src="{{ asset('storage/' . $property->featuredImage->image_path) }}" class="absolute inset-0 w-full h-full object-cover opacity-40 transition-transform duration-1000 group-hover:scale-105">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/60 to-transparent"></div>
        
        <div class="absolute inset-0 p-16 flex flex-col justify-end">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
                <div class="space-y-6">
                    <div class="flex gap-3">
                        <span class="px-5 py-2 bg-teal-600 text-white rounded-full text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-teal-900/20">{{ $property->status }}</span>
                        <span class="px-5 py-2 bg-white/10 backdrop-blur-md text-white border border-white/20 rounded-full text-[10px] font-black uppercase tracking-[0.2em]">Agent Portfolio</span>
                    </div>
                    <div>
                        <h2 class="text-6xl font-black text-white tracking-tighter leading-none mb-4">{{ $property->name }}</h2>
                        <div class="flex items-center text-slate-300 gap-3 font-bold text-sm tracking-tight">
                            <div class="w-2 h-2 rounded-full bg-teal-500 shadow-[0_0_10px_rgba(20,184,166,0.8)]"></div>
                            {{ $property->location }} · {{ $property->address }}
                        </div>
                    </div>
                </div>
                <div class="flex gap-6">
                    <div class="bg-white/5 backdrop-blur-2xl border border-white/10 p-8 rounded-[2.5rem] text-center min-w-[150px] shadow-2xl">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Inventory</div>
                        <div class="text-4xl font-black text-white">{{ $property->units->where('status','available')->count() }}</div>
                    </div>
                    <button class="bg-teal-600 p-8 rounded-[2.5rem] text-center min-w-[150px] shadow-2xl shadow-teal-900/40 border border-teal-500 flex flex-col items-center justify-center gap-2 hover:scale-105 transition-all">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <div class="text-[10px] font-black text-teal-100 uppercase tracking-[0.2em]">360° Tour</div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- TEAL & CHARCOAL ARCHITECTURAL GRID --}}
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-12">
        <div class="xl:col-span-3 space-y-16">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 tracking-tighter">Live Inventory Map</h3>
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] mt-2 flex items-center gap-2">
                        <span class="w-8 h-px bg-teal-500"></span>
                        Real-time Unit Availability
                    </p>
                </div>
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-2.5 text-[10px] font-black text-slate-400 uppercase tracking-widest"><div class="w-3 h-3 rounded-full bg-white border-2 border-slate-200"></div> Available</div>
                    <div class="flex items-center gap-2.5 text-[10px] font-black text-slate-400 uppercase tracking-widest"><div class="w-3 h-3 rounded-full bg-teal-600"></div> Booked</div>
                    <div class="flex items-center gap-2.5 text-[10px] font-black text-slate-400 uppercase tracking-widest"><div class="w-3 h-3 rounded-full bg-amber-500"></div> Hold</div>
                </div>
            </div>

            <div class="space-y-20 relative">
                {{-- Vertical Teal Spine --}}
                <div class="absolute left-[47px] top-0 bottom-0 w-px bg-gradient-to-b from-teal-500 via-slate-100 to-transparent opacity-40"></div>

                @php 
                    $unitsByFloor = $property->units->groupBy('floor')->sortKeysDesc();
                @endphp
                @foreach($unitsByFloor as $floor => $units)
                    <div class="relative pl-24">
                        {{-- Floor Identifier --}}
                        <div class="absolute left-0 top-0 w-24 h-full flex flex-col items-center">
                            <div class="w-12 h-12 rounded-2xl bg-white border-2 border-slate-100 shadow-sm flex items-center justify-center text-base font-black text-slate-400 group-hover:border-teal-500 transition-all">
                                {{ $floor }}
                            </div>
                            <div class="text-[8px] font-black text-slate-300 uppercase tracking-widest mt-2">FLOOR</div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-8">
                            @foreach($units->sortBy('unit_number') as $u)
                                <div class="group relative h-40 rounded-[2.5rem] p-8 transition-all duration-500 hover:-translate-y-3 {{ $u->status === 'available' ? 'bg-white border-2 border-slate-100 shadow-sm hover:border-teal-600 hover:shadow-2xl hover:shadow-teal-100' : ($u->status === 'hold' ? 'bg-amber-50 border-2 border-amber-200 shadow-sm' : 'bg-teal-600 text-white shadow-2xl shadow-teal-300') }}">
                                    
                                    <div class="flex flex-col h-full justify-between">
                                        <div>
                                            <div class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-1">{{ $u->type }}</div>
                                            <div class="text-3xl font-black tracking-tighter leading-none">{{ $u->unit_number }}</div>
                                        </div>
                                        <div>
                                            <div class="text-[10px] font-black uppercase tracking-[0.2em] {{ $u->status === 'available' ? 'text-teal-600' : 'text-teal-100' }}">
                                                ₹{{ number_format($u->price/100000, 1) }}L
                                            </div>
                                            <div class="text-[8px] text-slate-400 font-black uppercase tracking-widest mt-1 opacity-60">{{ $u->size_sqft }} SQFT</div>
                                        </div>
                                    </div>

                                    {{-- Info Overaly on Hover --}}
                                    <div class="absolute inset-0 bg-slate-900/95 rounded-[2.5rem] p-6 flex flex-col justify-center items-center text-center opacity-0 group-hover:opacity-100 transition-all duration-300 z-10 scale-95 group-hover:scale-100">
                                        <div class="text-[9px] font-black text-teal-500 uppercase tracking-[0.2em] mb-2">{{ $u->status }}</div>
                                        <div class="text-sm font-bold text-white mb-3">{{ $u->features ?: 'Premium unit layout' }}</div>
                                        <div class="w-10 h-10 rounded-full bg-teal-600 flex items-center justify-center text-white">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- AGENT ANALYTICS SIDEBAR --}}
        <div class="space-y-10">
            <div class="card p-10 bg-white shadow-xl border border-slate-50 rounded-[3.5rem] relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-teal-50 rounded-full -mr-16 -mt-16 opacity-50"></div>
                <h4 class="text-xl font-black text-slate-900 mb-8 tracking-tighter relative">Project Insights</h4>
                <div class="space-y-8 relative">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="p-5 bg-slate-50 rounded-[2.5rem] text-center border border-slate-100">
                            <div class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1.5">Avg. Price</div>
                            <div class="text-base font-black text-slate-900">₹{{ number_format($property->units->avg('price')/100000, 1) }}L</div>
                        </div>
                        <div class="p-5 bg-slate-50 rounded-[2.5rem] text-center border border-slate-100">
                            <div class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1.5">Floor Count</div>
                            <div class="text-base font-black text-slate-900">{{ $property->units->max('floor') }}</div>
                        </div>
                    </div>

                    <div class="p-8 bg-slate-900 rounded-[2.5rem] text-white">
                        <h5 class="text-xs font-black uppercase tracking-[0.2em] mb-4 text-teal-400">Amenities</h5>
                        <div class="space-y-3">
                            @foreach($property->amenities ?? [] as $a)
                                <div class="flex items-center gap-3 text-xs font-bold">
                                    <div class="w-1.5 h-1.5 rounded-full bg-teal-500"></div>
                                    {{ $a }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-10 bg-teal-600 text-white shadow-2xl shadow-teal-900/20 border-0 rounded-[3.5rem] relative overflow-hidden">
                <div class="absolute -right-12 -top-12 opacity-10">
                    <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                </div>
                <h4 class="text-xl font-black mb-4 tracking-tighter relative">Need Help?</h4>
                <p class="text-xs text-teal-100 font-medium mb-8 leading-relaxed relative">Connect with the project coordinator for special pricing or bulk deal approvals.</p>
                <button class="w-full py-5 bg-white text-teal-700 rounded-[2rem] font-black uppercase tracking-[0.2em] text-[10px] hover:bg-teal-50 transition-all shadow-xl">Contact Coordinator</button>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>

@endsection
