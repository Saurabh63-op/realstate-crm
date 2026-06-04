@extends('layouts.builder')
@section('page_title', 'Real Estate Portfolio')
@section('content')

<div class="animate-fade-in space-y-12">
    {{-- MINIMALIST SEARCH --}}
    <div class="flex flex-col lg:flex-row justify-between items-center gap-6">
        <div class="flex-1 w-full relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search project..." class="w-full pl-6 pr-12 py-4 bg-white border border-slate-200 rounded-2xl text-sm font-medium focus:ring-0 focus:border-slate-900 transition-all placeholder:text-slate-300">
            <svg class="w-5 h-5 absolute right-6 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <a href="{{ route('builder.properties.create') }}" class="w-full lg:w-auto px-10 py-4 bg-slate-900 text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-black transition-all shadow-xl shadow-slate-200">
            Add New Property
        </a>
    </div>

    {{-- REFINED SLATE GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($properties as $p)
            <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-slate-100 flex flex-col relative">
                {{-- Media --}}
                <div class="relative h-64 overflow-hidden bg-slate-50">
                    @if($p->featuredImage)
                        <img src="{{ asset('storage/' . $p->featuredImage->image_path) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-slate-50 to-slate-100 opacity-50"></div>
                            <span class="relative text-5xl font-black text-slate-200 tracking-tighter">{{ substr($p->name, 0, 1) }}</span>
                        </div>
                    @endif
                    
                    {{-- Status --}}
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-white/90 backdrop-blur-md rounded-full text-[9px] font-black uppercase tracking-widest text-slate-900 shadow-sm">
                            {{ $p->status }}
                        </span>
                    </div>

                    {{-- Pricing (Subtle Glass) --}}
                    <div class="absolute bottom-4 left-4 right-4">
                        <div class="bg-white/80 backdrop-blur-md px-4 py-2 rounded-xl border border-white/40 flex justify-between items-center shadow-lg">
                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Pricing</span>
                            <span class="text-xs font-black text-slate-900">{{ $p->price_range ?: 'Call Us' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Details --}}
                <div class="p-8 flex-1 flex flex-col">
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-slate-900 group-hover:text-amber-600 transition-colors duration-300 leading-tight mb-1">{{ $p->name }}</h3>
                        <div class="flex items-center text-slate-400 text-[10px] font-bold mb-6 gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $p->location }}
                        </div>

                        <div class="flex gap-10 mb-8">
                            <div class="space-y-0.5">
                                <div class="text-[8px] font-black text-slate-300 uppercase tracking-[0.2em]">Inventory</div>
                                <div class="text-sm font-black text-slate-900">{{ $p->units_count }} <span class="text-[10px] text-slate-400 font-bold">Units</span></div>
                            </div>
                            <div class="space-y-0.5">
                                <div class="text-[8px] font-black text-slate-300 uppercase tracking-[0.2em]">Interest</div>
                                <div class="text-sm font-black text-slate-900">{{ $p->leads_count }} <span class="text-[10px] text-slate-400 font-bold">Leads</span></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('builder.properties.show', $p) }}" class="flex-1 py-4 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-[0.2em] text-center hover:bg-black transition-all">
                            Manage Inventory
                        </a>
                        <a href="{{ route('builder.properties.edit', $p) }}" class="w-12 h-12 bg-slate-50 text-slate-300 rounded-xl flex items-center justify-center hover:bg-amber-50 hover:text-amber-600 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <p class="text-slate-400 text-sm font-medium">No projects found.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $properties->withQueryString()->links() }}
    </div>
</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
</style>

@endsection
