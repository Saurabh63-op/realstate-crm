@extends('layouts.builder')
@section('page_title', 'Inventory Intelligence')
@section('content')

<div class="animate-fade-in space-y-12" x-data="{ 
    editModal: false, 
    activeUnit: { id: '', unit_number: '', type: '', floor: '', block: '', size_sqft: '', price: '', features: '' },
    openEdit(unit) {
        this.activeUnit = JSON.parse(JSON.stringify(unit));
        this.editModal = true;
    }
}">
    {{-- REFINED LUXURY BANNER --}}
    <div class="relative rounded-[4rem] overflow-hidden bg-slate-900 h-[450px] shadow-2xl group border border-white/5">
        @if($property->featuredImage)
            <img src="{{ asset('storage/' . $property->featuredImage->image_path) }}" class="absolute inset-0 w-full h-full object-cover opacity-40 transition-transform duration-1000 group-hover:scale-105">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/60 to-transparent"></div>
        
        <div class="absolute inset-0 p-16 flex flex-col justify-end">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
                <div class="space-y-6">
                    <div class="flex gap-3">
                        <span class="px-5 py-2 bg-amber-600 text-white rounded-full text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-amber-900/20">{{ $property->status }}</span>
                        <span class="px-5 py-2 bg-white/10 backdrop-blur-md text-white border border-white/20 rounded-full text-[10px] font-black uppercase tracking-[0.2em]">Luxury Estate</span>
                    </div>
                    <div>
                        <h2 class="text-6xl font-black text-white tracking-tighter leading-none mb-4">{{ $property->name }}</h2>
                        <div class="flex items-center text-slate-300 gap-3 font-bold text-sm tracking-tight">
                            <div class="w-2 h-2 rounded-full bg-amber-500 shadow-[0_0_10px_rgba(245,158,11,0.8)]"></div>
                            {{ $property->location }} · {{ $property->address }}
                        </div>
                    </div>
                </div>
                <div class="flex gap-6">
                    <div class="bg-white/5 backdrop-blur-2xl border border-white/10 p-8 rounded-[2.5rem] text-center min-w-[150px] shadow-2xl">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Available</div>
                        <div class="text-4xl font-black text-white">{{ $property->units->where('status','available')->count() }}</div>
                    </div>
                    <div class="bg-amber-600 p-8 rounded-[2.5rem] text-center min-w-[150px] shadow-2xl shadow-amber-900/40 border border-amber-500">
                        <div class="text-[10px] font-black text-amber-100 uppercase tracking-[0.2em] mb-2">Total Units</div>
                        <div class="text-4xl font-black text-white">{{ $property->units->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CHARCOAL & GOLD INVENTORY MAP --}}
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-12">
        <div class="xl:col-span-3 space-y-16">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 tracking-tighter">Architectural Grid</h3>
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] mt-2 flex items-center gap-2">
                        <span class="w-8 h-px bg-amber-500"></span>
                        Floor Distribution Protocol
                    </p>
                </div>
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-2.5 text-[10px] font-black text-slate-400 uppercase tracking-widest"><div class="w-3 h-3 rounded-full bg-white border-2 border-slate-200"></div> Free</div>
                    <div class="flex items-center gap-2.5 text-[10px] font-black text-slate-400 uppercase tracking-widest"><div class="w-3 h-3 rounded-full bg-slate-900"></div> Booked</div>
                    <div class="flex items-center gap-2.5 text-[10px] font-black text-slate-400 uppercase tracking-widest"><div class="w-3 h-3 rounded-full bg-amber-500"></div> Hold</div>
                </div>
            </div>

            <div class="space-y-20 relative">
                {{-- Vertical Gold Spine --}}
                <div class="absolute left-[47px] top-0 bottom-0 w-px bg-gradient-to-b from-amber-500 via-slate-100 to-transparent opacity-40"></div>

                @php 
                    $unitsByFloor = $property->units->groupBy('floor')->sortKeysDesc();
                @endphp
                @foreach($unitsByFloor as $floor => $units)
                    <div class="relative pl-24">
                        {{-- Floor Identifier --}}
                        <div class="absolute left-0 top-0 w-24 h-full flex flex-col items-center">
                            <div class="w-12 h-12 rounded-2xl bg-white border-2 border-slate-100 shadow-sm flex items-center justify-center text-base font-black text-slate-400 group-hover:border-amber-500 transition-all">
                                {{ $floor }}
                            </div>
                            <div class="text-[8px] font-black text-slate-300 uppercase tracking-widest mt-2">FLOOR</div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-8">
                            @foreach($units->sortBy('unit_number') as $u)
                                <div @click="openEdit({{ json_encode($u) }})" 
                                     class="group relative h-40 rounded-[2.5rem] p-8 cursor-pointer transition-all duration-500 hover:-translate-y-3 {{ $u->status === 'available' ? 'bg-white border-2 border-slate-100 shadow-sm hover:border-amber-600 hover:shadow-2xl hover:shadow-amber-100' : ($u->status === 'hold' ? 'bg-amber-50 border-2 border-amber-200 shadow-sm' : 'bg-slate-900 text-white shadow-2xl shadow-slate-300') }}">
                                    
                                    <div class="flex flex-col h-full justify-between">
                                        <div>
                                            <div class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-1">{{ $u->type }}</div>
                                            <div class="text-3xl font-black tracking-tighter leading-none">{{ $u->unit_number }}</div>
                                        </div>
                                        <div>
                                            <div class="text-[10px] font-black uppercase tracking-[0.2em] {{ $u->status === 'available' ? 'text-amber-600' : 'text-amber-500' }}">
                                                ₹{{ number_format($u->price/100000, 1) }}L
                                            </div>
                                            <div class="text-[8px] text-slate-400 font-black uppercase tracking-widest mt-1 opacity-60">{{ $u->size_sqft }} SQFT</div>
                                        </div>
                                    </div>

                                    {{-- Micro-actions --}}
                                    <div class="absolute top-6 right-6 opacity-0 group-hover:opacity-100 transition-all duration-300 scale-90 group-hover:scale-100">
                                        <div class="w-10 h-10 rounded-2xl flex items-center justify-center border shadow-xl {{ $u->status === 'available' || $u->status === 'hold' ? 'bg-amber-600 text-white border-amber-500 shadow-amber-600/20' : 'bg-white text-slate-900 border-white/20' }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- REFINED SIDEBAR --}}
        <div class="space-y-10">
            <div class="card p-10 bg-white shadow-xl border border-slate-50 rounded-[3.5rem] relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-amber-50 rounded-full -mr-16 -mt-16 opacity-50"></div>
                <h4 class="text-xl font-black text-slate-900 mb-8 tracking-tighter relative">Project Health</h4>
                <div class="space-y-8 relative">
                    <div>
                        <div class="flex justify-between text-[10px] font-black uppercase tracking-[0.2em] mb-3">
                            <span class="text-slate-400">Sold Inventory</span>
                            <span class="text-amber-600">{{ number_format(($property->units->where('status','booked')->count() / max($property->units->count(),1))*100, 1) }}%</span>
                        </div>
                        <div class="h-5 bg-slate-50 rounded-full overflow-hidden shadow-inner flex p-1.5 border border-slate-100">
                            <div class="h-full bg-gradient-to-r from-amber-500 to-amber-700 rounded-full shadow-lg transition-all duration-1000" style="width: {{ ($property->units->where('status','booked')->count() / max($property->units->count(),1))*100 }}%"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="p-5 bg-slate-50 rounded-[2.5rem] text-center border border-slate-100">
                            <div class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1.5">Avg. Price</div>
                            <div class="text-base font-black text-slate-900">₹{{ number_format($property->units->avg('price')/100000, 1) }}L</div>
                        </div>
                        <div class="p-5 bg-slate-50 rounded-[2.5rem] text-center border border-slate-100">
                            <div class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1.5">Avg. Size</div>
                            <div class="text-base font-black text-slate-900">{{ number_format($property->units->avg('size_sqft'), 0) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-10 bg-slate-950 text-white shadow-2xl border-0 rounded-[3.5rem] relative overflow-hidden">
                <div class="absolute -right-12 -top-12 opacity-5 text-amber-500">
                    <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h4 class="text-xl font-black mb-8 tracking-tighter relative">Active Intelligence</h4>
                <div class="space-y-5 relative">
                    @forelse($property->leads->take(5) as $l)
                        <div class="flex items-center gap-5 p-4 rounded-[1.5rem] bg-white/5 hover:bg-white/10 transition-all border border-white/5 group">
                            <div class="w-10 h-10 rounded-xl bg-amber-600 flex items-center justify-center text-[11px] font-black uppercase shadow-lg shadow-amber-900/40">
                                {{ substr($l->client_name, 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-bold truncate group-hover:text-amber-500 transition-colors">{{ $l->client_name }}</div>
                                <div class="text-[9px] text-slate-500 uppercase tracking-[0.2em] font-black mt-0.5">{{ $l->status }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 italic">No inquiries recorded.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- REFINED GOLD EDIT MODAL --}}
    <div x-show="editModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-950/80 backdrop-blur-xl"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-90"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-90"
         x-cloak>
        
        <div class="bg-white w-full max-w-2xl rounded-[4rem] shadow-2xl overflow-hidden border border-white/20" @click.away="editModal = false">
            <div class="bg-slate-900 p-10 text-white relative">
                <div class="absolute -right-12 -top-12 text-white/5">
                    <svg class="w-56 h-56" fill="currentColor" viewBox="0 0 24 24"><path d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/></svg>
                </div>
                <div class="relative">
                    <h3 class="text-4xl font-black tracking-tighter">Edit Protocol</h3>
                    <p class="text-[11px] text-amber-500 uppercase tracking-[0.3em] font-black mt-2">Configuring Architecture · Unit <span x-text="activeUnit.unit_number"></span></p>
                </div>
                <button @click="editModal = false" class="absolute top-10 right-10 p-4 hover:bg-white/10 rounded-3xl transition-all">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <form :action="'/builder/units/' + activeUnit.id + '/update'" method="POST" class="p-12 space-y-10">
                @csrf
                <div class="grid grid-cols-2 gap-10">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Unit Identifier</label>
                        <input type="text" name="unit_number" x-model="activeUnit.unit_number" class="w-full px-6 py-5 bg-slate-50 border border-slate-100 rounded-[2rem] text-sm font-black focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all shadow-inner">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Configuration</label>
                        <input type="text" name="type" x-model="activeUnit.type" class="w-full px-6 py-5 bg-slate-50 border border-slate-100 rounded-[2rem] text-sm font-black focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all shadow-inner">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-8">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Level</label>
                        <input type="number" name="floor" x-model="activeUnit.floor" class="w-full px-6 py-5 bg-slate-50 border border-slate-100 rounded-[2rem] text-sm font-black focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all shadow-inner text-center">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Block</label>
                        <input type="text" name="block" x-model="activeUnit.block" class="w-full px-6 py-5 bg-slate-50 border border-slate-100 rounded-[2rem] text-sm font-black focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all shadow-inner text-center">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Square Feet</label>
                        <input type="number" name="size_sqft" x-model="activeUnit.size_sqft" class="w-full px-6 py-5 bg-slate-50 border border-slate-100 rounded-[2rem] text-sm font-black focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all shadow-inner text-center">
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Final Valuation (INR)</label>
                    <input type="number" name="price" x-model="activeUnit.price" class="w-full px-8 py-6 bg-amber-50 text-amber-700 border border-amber-100 rounded-[2.5rem] text-2xl font-black focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all shadow-inner">
                </div>

                <div class="pt-8 flex gap-5">
                    <button type="button" @click="editModal = false" class="flex-1 py-6 bg-slate-100 text-slate-500 rounded-[2.5rem] font-black uppercase tracking-[0.2em] text-[10px] hover:bg-slate-200 transition-all">Dismiss</button>
                    <button type="submit" class="flex-1 py-6 bg-slate-900 text-white rounded-[2.5rem] font-black uppercase tracking-[0.2em] text-[10px] hover:bg-black hover:shadow-[0_20px_40px_-10px_rgba(0,0,0,0.3)] transition-all shadow-xl shadow-slate-200">Commit Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    @keyframes fade-in { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>

@endsection
