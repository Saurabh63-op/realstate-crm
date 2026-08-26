@extends('layouts.customer')
@section('title', 'Payment History')
@section('content')

<div class="animate-fade-in space-y-8">
    @if($booking)
    {{-- Property / Unit Info --}}
    <div class="card p-8 bg-white shadow-sm border-0">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h3 class="text-2xl font-black text-gray-900 mb-4">Booking Details</h3>
                <div class="space-y-3">
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Booking Number</div>
                        <div class="font-mono text-sm font-black text-indigo-600">{{ $booking->booking_number }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Booking Date</div>
                        <div class="text-sm font-bold text-gray-900">{{ $booking->booking_date->format('d M, Y') }}</div>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-2xl font-black text-gray-900 mb-4">Property / Unit</h3>
                <div class="space-y-3">
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Project</div>
                        <div class="text-sm font-bold text-gray-900">{{ $booking->property->name }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Unit</div>
                        <div class="text-sm font-bold text-gray-900">{{ $booking->unit->unit_number ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card p-6 border-0 shadow-sm bg-white">
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Deal Value</div>
            <div class="text-2xl font-black text-gray-900">₹{{ number_format($booking->total_amount, 2) }}</div>
        </div>
        <div class="card p-6 border-0 shadow-sm bg-white">
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Paid</div>
            <div class="text-2xl font-black text-green-600">₹{{ number_format($booking->paid_amount, 2) }}</div>
        </div>
        <div class="card p-6 border-0 shadow-sm bg-white">
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Balance Due</div>
            <div class="text-2xl font-black text-red-600">₹{{ number_format($booking->balance, 2) }}</div>
        </div>
    </div>

    {{-- Payment Ledger Table --}}
    <div class="card p-8 bg-white shadow-sm border-0 overflow-hidden">
        <h3 class="text-2xl font-black text-gray-900 mb-6">Payment Ledger</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left py-3 px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Milestone</th>
                        <th class="text-left py-3 px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Due Date</th>
                        <th class="text-left py-3 px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Paid Date</th>
                        <th class="text-right py-3 px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Amount</th>
                        <th class="text-left py-3 px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Method</th>
                        <th class="text-left py-3 px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Transaction ID</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($booking->payments as $p)
                        <tr class="border-b border-gray-50 hover:bg-indigo-50/30 transition-colors">
                            <td class="py-4 px-4 font-bold text-gray-900">{{ $p->milestone ?: 'Installment' }}</td>
                            <td class="py-4 px-4 text-gray-600">{{ $p->due_date?->format('d M, Y') ?? '—' }}</td>
                            <td class="py-4 px-4 text-gray-600">{{ $p->paid_date?->format('d M, Y') ?? '—' }}</td>
                            <td class="py-4 px-4 text-right font-black text-indigo-600">₹{{ number_format($p->amount, 2) }}</td>
                            <td class="py-4 px-4 text-gray-600 uppercase text-xs font-bold">{{ $p->payment_method ?? '—' }}</td>
                            <td class="py-4 px-4 text-gray-500 font-mono text-xs">{{ $p->transaction_id ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 italic">No payments recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
