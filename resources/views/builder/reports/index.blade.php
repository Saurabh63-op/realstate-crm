@extends('layouts.builder')
@section('page_title', 'Finance & Analytics Hub')
@section('content')

<div class="animate-fade-in space-y-6">
    {{-- FINANCE TOP CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @php
            $f_stats = [
                ['Total Revenue', '₹' . number_format($sales->sum('revenue')/100000, 1) . 'L', 'bg-emerald-50 text-emerald-700', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2'],
                ['Pending Payouts', '₹4.2L', 'bg-rose-50 text-rose-700', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ['Taxes (GST)', '₹8.1L', 'bg-blue-50 text-blue-700', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                ['Operational Exp.', '₹2.8L', 'bg-amber-50 text-amber-700', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
        @endphp
        @foreach($f_stats as $s)
            <div class="card p-5 border-0 shadow-sm bg-white flex items-center gap-4 hover:shadow-lg transition-all">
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
        {{-- REVENUE CHART --}}
        <div class="lg:col-span-2 card p-6 bg-white shadow-sm overflow-hidden">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Revenue Flow</h3>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Monthly Cash Inflow vs Outflow</p>
                </div>
                <div class="flex gap-2">
                    <button class="px-3 py-1 bg-gray-50 border border-gray-100 rounded-lg text-[10px] font-bold text-gray-500 uppercase">Export P&L</button>
                </div>
            </div>
            <div class="h-80 relative">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        {{-- TAX & GST BREAKDOWN --}}
        <div class="card p-6 bg-white shadow-sm overflow-hidden">
            <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6">Tax Liability (GST)</h3>
            <div class="space-y-6">
                <div class="flex justify-between items-end border-b border-gray-50 pb-4">
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase">Input Tax Credit</div>
                        <div class="text-lg font-black text-gray-900">₹1.24L</div>
                    </div>
                    <div class="text-right">
                        <div class="text-[10px] font-bold text-gray-400 uppercase">Output GST</div>
                        <div class="text-lg font-black text-rose-600">₹9.34L</div>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500 font-medium">CGST (9%)</span>
                        <span class="font-bold">₹4.67L</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500 font-medium">SGST (9%)</span>
                        <span class="font-bold">₹4.67L</span>
                    </div>
                    <div class="pt-2 border-t border-gray-50 flex justify-between items-center">
                        <span class="text-sm font-black text-gray-900">Net Tax Payable</span>
                        <span class="text-lg font-black text-rose-600">₹8.10L</span>
                    </div>
                </div>

                <div class="p-4 bg-blue-50 rounded-2xl border border-blue-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white text-blue-600 rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="text-[10px] font-bold text-blue-800 leading-tight">Next GST Filing Deadline:<br><span class="text-sm font-black">20 June, 2026</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- BROKER PAYOUTS --}}
        <div class="card p-6 bg-white shadow-sm overflow-hidden">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Broker Commission Status</h3>
            <div class="space-y-4">
                @foreach($agentPerf->take(4) as $a)
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-gray-50 hover:bg-white hover:shadow-xl transition-all border border-transparent hover:border-indigo-50 group">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center font-bold text-indigo-600 shadow-sm">
                                {{ $a->initials() }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-gray-900">{{ $a->name }}</div>
                                <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $a->bookings_count }} Bookings · {{ $a->commission_rate }}% Rate</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-black text-indigo-600">₹{{ number_format($a->bookings_sum_total_amount * ($a->commission_rate/100) / 1000, 1) }}K</div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase">Pending Payout</div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="mt-6 w-full py-3 border-2 border-dashed border-gray-100 rounded-xl text-xs font-bold text-gray-400 hover:border-indigo-200 hover:text-indigo-600 transition-all uppercase tracking-widest">Process All Payouts</button>
        </div>

        {{-- EXPENSE LOG --}}
        <div class="card p-6 bg-white shadow-sm overflow-hidden">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Operational Expenses</h3>
            <div class="space-y-4">
                @php
                    $expenses = [
                        ['Office Rent - May', '₹85,000', 'Fixed', '12 May'],
                        ['Digital Marketing (FB/Google)', '₹1,20,000', 'Marketing', '10 May'],
                        ['Staff Salaries - Partial', '₹75,000', 'Payroll', '05 May'],
                    ];
                @endphp
                @foreach($expenses as $e)
                    <div class="flex items-center justify-between p-4 rounded-2xl border border-gray-50 group hover:bg-gray-50 transition-all">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-rose-500 group-hover:bg-rose-50">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-gray-900">{{ $e[0] }}</div>
                                <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $e[2] }} · {{ $e[3] }}</div>
                            </div>
                        </div>
                        <div class="text-sm font-black text-rose-600">{{ $e[1] }}</div>
                    </div>
                @endforeach
            </div>
            <button class="mt-6 w-full py-3 bg-gray-50 text-gray-400 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-gray-100 transition-all">+ Add New Expense</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const rctx = document.getElementById('revenueChart').getContext('2d');
    const salesData = @json($sales);
    
    new Chart(rctx, {
        type: 'line',
        data: {
            labels: salesData.map(s => s.month).reverse(),
            datasets: [
                {
                    label: 'Revenue',
                    data: salesData.map(s => s.revenue / 100000).reverse(),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 4
                },
                {
                    label: 'Expenses',
                    data: [1.2, 2.5, 1.8, 3.2, 2.1, 2.8],
                    borderColor: '#f43f5e',
                    borderDash: [5, 5],
                    fill: false,
                    tension: 0.4,
                    borderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, font: { size: 10, weight: 'bold' } } } },
            scales: {
                y: { grid: { color: '#f3f4f6' }, ticks: { font: { size: 10, weight: 'bold' } } },
                x: { grid: { display: false }, ticks: { font: { size: 10, weight: 'bold' } } }
            }
        }
    });
</script>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
</style>

@endsection
