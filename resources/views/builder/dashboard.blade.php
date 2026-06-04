@extends('layouts.builder')
@section('page_title', 'Master Executive Dashboard')
@section('content')

<div class="animate-fade-in space-y-6">
    {{-- MASTER STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $admin_stats = [
                ['Portfolio Revenue', '₹' . number_format($stats['revenue']/100000, 1) . 'L', 'bg-indigo-50 text-indigo-700', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2'],
                ['Total Bookings', $stats['bookings'], 'bg-emerald-50 text-emerald-700', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['Lead Velocity', $stats['leads'], 'bg-amber-50 text-amber-700', 'M13 10V3L4 14h7v7l9-11h-7z'],
                ['Active Agents', $stats['agents'], 'bg-rose-50 text-rose-700', 'M17 20v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 12a4 4 0 100-8 4 4 0 000 8z'],
            ];
        @endphp
        @foreach($admin_stats as $s)
            <div class="card p-6 border-0 shadow-sm bg-white relative overflow-hidden group hover:shadow-xl transition-all">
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
        {{-- EXECUTIVE CHART --}}
        <div class="lg:col-span-2 card p-8 bg-white shadow-sm overflow-hidden relative">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h3 class="text-2xl font-black text-gray-900">Revenue Performance</h3>
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Global collection trend across all projects</p>
                </div>
                <div class="p-2 bg-gray-50 rounded-xl flex gap-2">
                    <button class="px-4 py-1.5 bg-white shadow-sm rounded-lg text-xs font-bold text-indigo-600">6 Months</button>
                    <button class="px-4 py-1.5 text-xs font-bold text-gray-400 hover:text-indigo-600 transition-colors">1 Year</button>
                </div>
            </div>
            <div class="h-80 relative">
                <canvas id="adminRevenueChart"></canvas>
            </div>
        </div>

        {{-- PIPELINE FUNNEL --}}
        <div class="card p-8 bg-white shadow-sm flex flex-col">
            <h3 class="text-lg font-black text-gray-900 mb-8 uppercase tracking-tighter">Conversion Pipeline</h3>
            <div class="flex-1 space-y-6">
                @php
                    $pipeline_stages = [
                        ['New', $pipeline['new'] ?? 0, 'bg-gray-100', 'text-gray-400'],
                        ['Contacted', $pipeline['contacted'] ?? 0, 'bg-blue-100', 'text-blue-400'],
                        ['Site Visits', $stats['visits'], 'bg-amber-100', 'text-amber-400'],
                        ['Bookings', $stats['bookings'], 'bg-emerald-100', 'text-emerald-400'],
                    ];
                    $max = $totalLeads;
                @endphp
                @foreach($pipeline_stages as $stage)
                    <div class="relative">
                        <div class="flex justify-between text-[10px] font-black uppercase mb-1.5">
                            <span class="text-gray-500">{{ $stage[0] }}</span>
                            <span class="{{ str_replace('bg-','text-',$stage[2]) }}">{{ $stage[1] }}</span>
                        </div>
                        <div class="h-3 {{ $stage[2] }} rounded-full overflow-hidden shadow-inner flex">
                            <div class="h-full {{ str_replace('100','500',$stage[2]) }} rounded-full shadow-lg transition-all duration-1000" style="width: {{ ($stage[1]/$max)*100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8 pt-6 border-t border-gray-50 text-center">
                <div class="text-[10px] font-bold text-gray-400 uppercase mb-1">Average Conversion Rate</div>
                <div class="text-3xl font-black text-indigo-600">{{ number_format(($stats['bookings']/$max)*100, 1) }}%</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- TOP AGENTS --}}
        <div class="card p-6 bg-white shadow-sm overflow-hidden">
            <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center justify-between">
                Agent Performance
                <a href="{{ route('builder.agents.index') }}" class="text-[10px] font-black text-indigo-600 uppercase hover:underline">View All</a>
            </h3>
            <div class="space-y-4">
                @foreach($agents as $a)
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-gray-50 hover:bg-white hover:shadow-xl transition-all border border-transparent hover:border-indigo-50 group">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-white border border-gray-100 flex items-center justify-center font-black text-indigo-600 shadow-sm">
                                {{ $a->initials() }}
                            </div>
                            <div>
                                <div class="text-base font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $a->name }}</div>
                                <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $a->leads_count }} Leads · {{ $a->bookings_count ?? 0 }} Deals</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-base font-black text-emerald-600">₹{{ number_format(($a->bookings_sum_total_amount ?? 0)/100000, 1) }}L</div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase">Total Value</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- RECENT DEALS --}}
        <div class="card p-6 bg-white shadow-sm overflow-hidden">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Master Activity Stream</h3>
            <div class="space-y-4">
                @foreach($recentLeads as $l)
                    <div class="flex items-center gap-4 p-4 rounded-2xl border border-gray-50 hover:bg-gray-50 transition-all group">
                        <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-indigo-50 group-hover:text-indigo-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-bold text-gray-900 truncate">{{ $l->client_name }}</div>
                            <div class="text-[10px] text-gray-500 truncate italic">Assigned to {{ $l->agent->name ?? 'None' }} · {{ $l->property->name ?? 'Property' }}</div>
                        </div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase">{{ $l->created_at->diffForHumans() }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const actx = document.getElementById('adminRevenueChart').getContext('2d');
    const grad = actx.createLinearGradient(0, 0, 0, 400);
    grad.addColorStop(0, 'rgba(79, 70, 229, 0.4)');
    grad.addColorStop(1, 'rgba(79, 70, 229, 0)');

    new Chart(actx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Global Revenue',
                data: [45, 52, 38, 65, 48, 72],
                borderColor: '#4f46e5',
                borderWidth: 5,
                fill: true,
                backgroundColor: grad,
                tension: 0.4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#4f46e5',
                pointBorderWidth: 3,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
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
