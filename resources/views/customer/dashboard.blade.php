@extends('layouts.customer')
@section('title', 'My Dashboard')
@section('content')

<div class="animate-fade-in space-y-8">
    @if($booking)
    {{-- OVERVIEW CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @php
            $portal_stats = [
                ['Total Property Value', '₹' . number_format($booking->total_amount/100000, 2) . 'L', 'bg-indigo-50 text-indigo-700', 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                ['Paid Amount', '₹' . number_format($booking->paid_amount/100000, 2) . 'L', 'bg-green-50 text-green-700', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['Outstanding Balance', '₹' . number_format($booking->balance/100000, 2) . 'L', 'bg-red-50 text-red-700', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
        @endphp
        @foreach($portal_stats as $s)
            <div class="card p-6 border-0 shadow-sm bg-white group hover:shadow-xl transition-all">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl {{ $s[2] }} flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s[3] }}"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $s[0] }}</div>
                        <div class="text-2xl font-black text-gray-900">{{ $s[1] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- UNIT DETAILS & PROGRESS --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="card p-8 bg-white shadow-sm border-0 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-5">
                <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div class="relative z-10">
                <h3 class="text-2xl font-black text-gray-900 mb-6">Unit Possession Status</h3>
                <div class="space-y-6">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold text-gray-500 uppercase tracking-widest">Construction Progress</span>
                            <span class="text-sm font-black text-indigo-600">65%</span>
                        </div>
                        <div class="h-3 bg-gray-100 rounded-full overflow-hidden shadow-inner flex">
                            <div class="h-full bg-gradient-to-r from-indigo-400 to-indigo-600 rounded-full transition-all duration-1000" style="width: 65%"></div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-2xl">
                            <div class="text-[10px] font-bold text-gray-400 uppercase mb-1">Project</div>
                            <div class="text-base font-black text-gray-900">{{ $booking->property->name }}</div>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-2xl">
                            <div class="text-[10px] font-bold text-gray-400 uppercase mb-1">Unit Number</div>
                            <div class="text-base font-black text-gray-900">{{ $booking->unit->unit_number ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RECENT PAYMENTS --}}
        <div class="card p-8 bg-white shadow-sm border-0">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-black text-gray-900">Recent Payments</h3>
                <a href="{{ route('customer.ledger') }}" class="text-xs font-bold text-indigo-600 hover:underline uppercase tracking-widest">View Full History</a>
            </div>
            <div class="space-y-4">
                @forelse($booking->payments->take(3) as $p)
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-gray-50 hover:bg-indigo-50 transition-all group">
                        <div class="w-12 h-12 rounded-xl bg-white flex flex-col items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                            <span class="text-[8px] font-bold text-gray-400 uppercase">{{ $p->paid_date->format('M') }}</span>
                            <span class="text-sm font-black text-gray-800">{{ $p->paid_date->format('d') }}</span>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-bold text-gray-900">{{ $p->milestone ?: 'Installment' }}</div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $p->payment_method }} · {{ $p->invoice_number }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-base font-black text-indigo-600">₹{{ number_format($p->amount, 0) }}</div>
                            <div class="text-[10px] text-green-600 font-bold uppercase">Paid</div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-gray-400 italic">No payments recorded yet.</div>
                @endforelse
            </div>
        </div>
    </div>
    @else
    <div class="card p-20 text-center border-dashed border-2 bg-white/50">
        <h3 class="text-xl font-bold text-gray-900 mb-2">No Active Bookings Found</h3>
        <p class="text-gray-500">Please contact your agent if you have recently booked a property.</p>
    </div>
    @endif
</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
</style>

@endsection
