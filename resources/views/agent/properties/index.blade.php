@extends('layouts.agent')
@section('page_title', 'Property Portfolio')
@section('content')

<div class="animate-fade-in space-y-10">
    {{-- MINIMALIST SEARCH --}}
    <div class="flex flex-col lg:flex-row justify-between items-center gap-6">
        <div class="flex-1 w-full relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search project..." class="w-full pl-6 pr-12 py-4 bg-white border border-slate-200 rounded-2xl text-sm font-medium focus:ring-0 focus:border-teal-600 transition-all placeholder:text-slate-300 shadow-sm">
            <svg class="w-5 h-5 absolute right-6 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <div class="flex items-center gap-3 w-full lg:w-auto text-[10px] font-black uppercase tracking-widest text-slate-400">
            <span class="w-8 h-px bg-slate-200"></span>
            Viewing All Active Projects
        </div>
    </div>

    {{-- REFINED AGENT GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($properties as $p)
            <a href="{{ route('agent.properties.show', $p) }}" class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-slate-100 flex flex-col relative">
                {{-- Media --}}
                <div class="relative h-64 overflow-hidden bg-slate-50">
                    @if($p->featuredImage)
                        <img src="{{ asset('storage/' . $p->featuredImage->image_path) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center relative overflow-hidden bg-gradient-to-br from-teal-50 to-teal-100">
                            <span class="relative text-5xl font-black text-teal-200 tracking-tighter">{{ substr($p->name, 0, 1) }}</span>
                        </div>
                    @endif
                    
                    {{-- Status Badge --}}
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-white/90 backdrop-blur-md rounded-full text-[9px] font-black uppercase tracking-widest text-teal-700 shadow-sm border border-white/50">
                            {{ $p->status }}
                        </span>
                    </div>

                    {{-- Pricing (Subtle Glass) --}}
                    <div class="absolute bottom-4 left-4 right-4">
                        <div class="bg-white/80 backdrop-blur-md px-4 py-2 rounded-xl border border-white/40 flex justify-between items-center shadow-lg">
                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Inventory Pricing</span>
                            <span class="text-xs font-black text-slate-900">{{ $p->price_range ?: 'Call Builder' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Details --}}
                <div class="p-8 flex-1 flex flex-col">
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-slate-900 group-hover:text-teal-600 transition-colors duration-300 leading-tight mb-1">{{ $p->name }}</h3>
                        <div class="flex items-center text-slate-400 text-[10px] font-bold mb-6 gap-1">
                            <svg class="w-3 h-3 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $p->location }}
                        </div>

                        <div class="flex gap-10">
                            <div class="space-y-0.5">
                                <div class="text-[8px] font-black text-slate-300 uppercase tracking-[0.2em]">Live Status</div>
                                <div class="text-sm font-black text-teal-600">{{ $p->units_count }} <span class="text-[10px] text-slate-400 font-bold uppercase">Units</span></div>
                            </div>
                            <div class="space-y-0.5">
                                <div class="text-[8px] font-black text-slate-300 uppercase tracking-[0.2em]">Interest</div>
                                <div class="text-sm font-black text-slate-900">{{ $p->leads_count }} <span class="text-[10px] text-slate-400 font-bold uppercase">Inquiries</span></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-between">
                        <span class="text-[10px] font-black text-teal-600 uppercase tracking-[0.2em] group-hover:translate-x-1 transition-transform inline-flex items-center gap-1">
                            Check Availability
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </span>
                        <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center text-teal-600 opacity-0 group-hover:opacity-100 transition-opacity">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full py-20 text-center">
                <p class="text-slate-400 text-sm font-medium">No properties assigned yet.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $properties->links() }}
    </div>
</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
</style>

@endsection
