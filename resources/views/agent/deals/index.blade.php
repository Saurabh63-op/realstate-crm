@extends('layouts.agent')
@section('page_title', 'Booking Management')
@section('content')

<div class="animate-fade-in space-y-6">
    {{-- BOOKING SUMMARY --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @php
            $booking_stats = [
                ['Active Bookings', count($bookings), 'bg-blue-50 text-blue-700', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['Total Collections', '₹' . number_format($bookings->sum('paid_amount')/100000, 1) . 'L', 'bg-green-50 text-green-700', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2'],
                ['Pending Receivables', '₹' . number_format($bookings->sum('balance')/100000, 1) . 'L', 'bg-red-50 text-red-700', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
        @endphp
        @foreach($booking_stats as $s)
            <div class="card p-6 border-0 shadow-sm bg-white relative overflow-hidden group">
                <div class="absolute -right-2 -bottom-2 opacity-5 group-hover:scale-110 transition-transform">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $s[3] }}"/></svg>
                </div>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- BOOKING LIST --}}
        <div class="lg:col-span-2 space-y-4">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Confirmed Bookings</h3>
            @forelse($bookings as $b)
                <div class="card p-0 bg-white shadow-sm border-0 hover:shadow-lg transition-all overflow-hidden group">
                    <div class="grid grid-cols-1 sm:grid-cols-4">
                        <div class="p-6 bg-gray-50 border-r border-gray-100 flex flex-col justify-center text-center sm:text-left">
                            <div class="text-[10px] font-bold text-gray-400 uppercase mb-1">Booking #</div>
                            <div class="font-mono text-xs font-black text-teal-600">{{ $b->booking_number }}</div>
                            <div class="mt-4 badge {{ $b->status === 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }} !rounded-md text-[10px] uppercase font-bold">
                                {{ $b->status }}
                            </div>
                        </div>
                        <div class="p-6 sm:col-span-3 space-y-4">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h4 class="text-lg font-black text-gray-900">{{ $b->lead->client_name ?? 'N/A' }}</h4>
                                    <p class="text-xs text-gray-500 font-medium">{{ $b->property->name ?? 'N/A' }} · Unit {{ $b->unit->unit_number ?? 'N/A' }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-[10px] font-bold text-gray-400 uppercase mb-1">Deal Value</div>
                                    <div class="text-lg font-black text-gray-900">₹{{ number_format($b->total_amount, 0) }}</div>
                                </div>
                            </div>
                            
                            <div class="space-y-1.5">
                                <div class="flex justify-between text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                                    <span>Payment Collected ({{ number_format($b->payment_progress, 1) }}%)</span>
                                    <span class="text-teal-600">₹{{ number_format($b->paid_amount, 0) }}</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden shadow-inner">
                                    <div class="h-full bg-gradient-to-r from-teal-400 to-teal-600 rounded-full transition-all duration-1000" style="width: {{ $b->payment_progress }}%"></div>
                                </div>
                                <div class="flex justify-between text-[10px] font-bold text-gray-500">
                                    <span>Remaining Balance: ₹{{ number_format($b->balance, 0) }}</span>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                                <div class="text-[10px] text-gray-400 font-medium italic">Booked on {{ $b->created_at->format('d M, Y') }}</div>
                                <div class="flex gap-2">
                                    <a href="{{ route('agent.payments.index', ['booking_id' => $b->id]) }}" class="px-3 py-1.5 bg-teal-50 text-teal-600 rounded-lg text-[10px] font-bold uppercase tracking-widest hover:bg-teal-600 hover:text-white transition-all">View Ledger</a>
                                    <a href="{{ route('agent.deals.show', $b) }}" class="px-3 py-1.5 bg-gray-50 text-gray-600 rounded-lg text-[10px] font-bold uppercase tracking-widest hover:bg-gray-200 transition-all">Quick Actions</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center card bg-gray-50 border-dashed border-2">
                    <p class="text-gray-500 italic">No bookings found in your portfolio.</p>
                </div>
            @endforelse
            <div class="mt-4">{{ $bookings->links() }}</div>
        </div>

        {{-- SIDEBAR: DUE REMINDERS & EMI TRACKER --}}
        <div class="space-y-6">
            <div class="card p-6 bg-white shadow-sm border-t-4 border-red-500">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6">Upcoming Dues (Next 7 Days)</h3>
                <div class="space-y-4">
                    @forelse($upcomingDues as $due)
                        <div class="p-4 rounded-2xl bg-red-50/50 border border-red-50 flex flex-col gap-2 relative group overflow-hidden">
                            <div class="absolute -right-2 -bottom-2 text-red-100 opacity-50 group-hover:scale-110 transition-transform">
                                <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-black text-red-600 uppercase">{{ $due->due_date ? $due->due_date->format('d M') : 'N/A' }}</span>
                                <span class="text-sm font-black text-gray-900">₹{{ number_format($due->amount, 0) }}</span>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-gray-900">{{ $due->booking->lead->client_name ?? 'N/A' }}</div>
                                <div class="text-[10px] text-gray-400 font-medium">{{ $due->booking->property->name ?? 'N/A' }} · {{ $due->milestone ?: 'EMI' }}</div>
                            </div>
                            <button class="mt-2 text-center py-2 bg-white rounded-xl text-[10px] font-bold text-red-600 uppercase tracking-widest border border-red-100 hover:bg-red-600 hover:text-white transition-all shadow-sm">Send Reminder</button>
                        </div>
                    @empty
                        <div class="p-4 bg-gray-50/50 text-gray-400 italic text-center text-xs rounded-2xl">
                            No upcoming dues in the next 7 days.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="card p-6 bg-white shadow-sm overflow-hidden">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-4">Collection Trend</h3>
                <div class="h-40">
                    <canvas id="collectionChart"></canvas>
                </div>
                <div class="mt-6 pt-6 border-t border-gray-50 grid grid-cols-2 gap-4">
                    <div class="text-center">
                        <div class="text-[10px] font-bold text-gray-400 uppercase">This Month</div>
                        <div class="text-lg font-black text-teal-600">₹{{ number_format($thisMonthCollection / 100000, 1) }}L</div>
                    </div>
                    <div class="text-center">
                        <div class="text-[10px] font-bold text-gray-400 uppercase">Growth</div>
                        <div class="text-lg font-black {{ $collectionGrowth >= 0 ? 'text-green-500' : 'text-red-500' }}">{{ $collectionGrowth >= 0 ? '+' : '' }}{{ $collectionGrowth }}%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const cctx = document.getElementById('collectionChart').getContext('2d');
    new Chart(cctx, {
        type: 'bar',
        data: {
            labels: ['{{ now()->subDays(6)->format('D') }}', '{{ now()->subDays(5)->format('D') }}', '{{ now()->subDays(4)->format('D') }}', '{{ now()->subDays(3)->format('D') }}', '{{ now()->subDays(2)->format('D') }}', '{{ now()->subDays(1)->format('D') }}', '{{ now()->format('D') }}'],
            datasets: [{
                label: 'Collections (L)',
                data: @json($weeklyCollections),
                backgroundColor: '#14b8a6',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { display: false },
                x: { grid: { display: false }, ticks: { font: { size: 10, weight: 'bold' } } }
            }
        }
    });
</script>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
    .badge { padding: 4px 12px; border-radius: 9999px; font-weight: 700; font-size: 10px; }
</style>

@endsection
