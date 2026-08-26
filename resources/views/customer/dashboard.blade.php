@extends('layouts.customer')
@section('title', 'My Portfolio Dashboard')
@section('content')

<div class="animate-slide-up space-y-8">
    @if($booking)
    {{-- OVERVIEW CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @php
            $portal_stats = [
                ['Total Unit Investment', '₹' . number_format($booking->total_amount/100000, 2) . 'L', 'from-blue-600/30 to-indigo-600/30 text-blue-400 border-blue-500/30', 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                ['Total Amount Settled', '₹' . number_format($booking->paid_amount/100000, 2) . 'L', 'from-emerald-600/30 to-teal-600/30 text-emerald-400 border-emerald-500/30', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['Outstanding Balance', '₹' . number_format($booking->balance/100000, 2) . 'L', 'from-amber-600/30 to-rose-600/30 text-amber-400 border-amber-500/30', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
        @endphp
        @foreach($portal_stats as $s)
            <div class="cinematic-glass p-6 rounded-2xl relative overflow-hidden group hover:border-blue-500/50 hover:shadow-[0_0_30px_rgba(59,130,246,0.15)] transition-all">
                <div class="flex items-center gap-4 relative z-10">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $s[2] }} border flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s[3] }}"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">{{ $s[0] }}</div>
                        <div class="text-3xl font-extrabold text-white font-display mt-0.5 tracking-tight">{{ $s[1] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- UNIT DETAILS & PROGRESS --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="cinematic-glass p-8 rounded-3xl relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-5 text-blue-400 pointer-events-none">
                <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div class="relative z-10">
                <h3 class="text-2xl font-extrabold text-white font-display tracking-tight mb-6 pb-3 border-b border-white/10">Unit Construction & Possession</h3>
                <div class="space-y-6">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-extrabold text-slate-400 uppercase tracking-widest">Structural Progress</span>
                            <span class="text-sm font-extrabold text-blue-400 font-display">65% Completed</span>
                        </div>
                        <div class="h-4 bg-slate-900/80 border border-white/10 rounded-full overflow-hidden p-0.5 shadow-inner">
                            <div class="h-full bg-gradient-to-r from-blue-600 via-indigo-500 to-teal-400 rounded-full transition-all duration-1000 shadow-lg" style="width: 65%"></div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 pt-2">
                        <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                            <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Development Project</div>
                            <div class="text-base font-extrabold text-white font-display">{{ $booking->property->name }}</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                            <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Allocated Unit</div>
                            <div class="text-base font-extrabold text-white font-display">{{ $booking->unit->unit_number ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RECENT PAYMENTS --}}
        <div class="cinematic-glass p-8 rounded-3xl">
            <div class="flex items-center justify-between mb-6 pb-3 border-b border-white/10">
                <h3 class="text-2xl font-extrabold text-white font-display tracking-tight">Recent Transactions</h3>
                <a href="{{ route('customer.ledger') }}" class="text-xs font-bold text-blue-400 hover:text-blue-300 uppercase tracking-wider">Full Ledger</a>
            </div>
            <div class="space-y-3">
                @forelse($booking->payments->take(3) as $p)
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/5 hover:border-blue-500/40 transition-all group">
                        <div class="w-12 h-12 rounded-xl bg-blue-500/20 border border-blue-500/30 text-blue-400 flex flex-col items-center justify-center font-display shadow-sm group-hover:scale-105 transition-transform">
                            <span class="text-[8px] font-extrabold uppercase leading-none">{{ $p->paid_date->format('M') }}</span>
                            <span class="text-sm font-extrabold leading-none mt-0.5 text-white">{{ $p->paid_date->format('d') }}</span>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-bold text-white">{{ $p->milestone ?: 'Installment' }}</div>
                            <div class="text-xs text-slate-400 font-medium">{{ $p->payment_method }} · {{ $p->invoice_number }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-base font-extrabold text-blue-400 font-display">₹{{ number_format($p->amount, 0) }}</div>
                            <div class="text-[10px] text-emerald-400 font-bold uppercase tracking-wider">Verified Paid</div>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400 italic text-sm">No payment records located.</div>
                @endforelse
            </div>
        </div>
    </div>
    @else
    <div class="cinematic-glass p-20 text-center rounded-3xl border-dashed border-2 border-white/10">
        <h3 class="text-xl font-extrabold text-white font-display mb-2">No Active Booking Records</h3>
        <p class="text-slate-400 text-sm">Please consult your executive real estate advisor to link your active property reservation.</p>
    </div>
    @endif
</div>

@endsection

