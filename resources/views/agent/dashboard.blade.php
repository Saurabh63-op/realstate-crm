@extends('layouts.agent')
@section('page_title', 'Agent Performance Hub')
@section('content')

<div class="animate-fade-in space-y-6">
    {{-- Top Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $stats_cards = [
                ['Portfolio Revenue', '₹' . number_format($stats['revenue']/100000, 2) . 'L', 'bg-teal-50 text-teal-700', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2'],
                ['Active Bookings', $stats['bookings'], 'bg-blue-50 text-blue-700', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ['Earned Commission', '₹' . number_format($stats['revenue'] * 0.02 / 1000, 1) . 'K', 'bg-purple-50 text-purple-700', 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                ['My Leads', $stats['leads'], 'bg-amber-50 text-amber-700', 'M17 20v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 12a4 4 0 100-8 4 4 0 000 8z'],
            ];
        @endphp
        @foreach($stats_cards as $c)
            <div class="card p-6 border-0 shadow-sm hover:shadow-lg transition-all group relative overflow-hidden bg-white">
                <div class="absolute -right-2 -bottom-2 opacity-5 group-hover:scale-110 transition-transform">
                    <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $c[3] }}"/></svg>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl {{ $c[2] }} flex items-center justify-center shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $c[3] }}"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $c[0] }}</div>
                        <div class="text-2xl font-black text-gray-900">{{ $c[1] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Performance Chart --}}
        <div class="lg:col-span-2 card p-6 bg-white shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Sales Performance</h3>
                    <p class="text-xs text-gray-500">Revenue growth over the last 6 months</p>
                </div>
                <select class="text-xs border-gray-200 rounded-lg bg-gray-50 font-bold text-gray-600">
                    <option>Last 6 Months</option>
                    <option>This Year</option>
                </select>
            </div>
            <div class="h-72 relative">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>

        {{-- Upcoming Tasks / Schedule --}}
        <div class="card p-6 bg-white shadow-sm overflow-hidden">
            <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center justify-between">
                My Schedule
                <span class="px-2 py-1 bg-amber-50 text-amber-600 rounded text-[10px] font-black uppercase">{{ count($todayFollowups) }} Today</span>
            </h3>
            <div class="space-y-4 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                @forelse($todayFollowups as $f)
                    <div class="group flex items-start gap-4 p-4 rounded-2xl bg-gray-50 hover:bg-white hover:shadow-xl hover:border-teal-100 border border-transparent transition-all">
                        <div class="w-11 h-11 rounded-xl bg-white border border-gray-100 flex flex-col items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                            <span class="text-[8px] font-bold text-gray-400 uppercase leading-none">{{ $f->followup_date->format('M') }}</span>
                            <span class="text-base font-black text-gray-800 leading-none mt-0.5">{{ $f->followup_date->format('d') }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-bold text-gray-900 truncate group-hover:text-teal-600 transition-colors">{{ $f->lead->client_name ?? 'Unknown' }}</div>
                            <div class="text-[10px] text-gray-500 font-medium flex items-center gap-1 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $f->followup_date->format('h:i A') }} · {{ ucfirst($f->type) }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="text-xs text-gray-400">All caught up! No tasks for today.</p>
                    </div>
                @endforelse
            </div>
            <a href="{{ route('agent.followups.index') }}" class="mt-6 block text-center py-3 border-2 border-dashed border-gray-100 rounded-xl text-xs font-bold text-gray-400 hover:border-teal-200 hover:text-teal-600 transition-all uppercase tracking-widest">Full Schedule</a>
        </div>
    </div>

    {{-- Bottom Section: Pipeline & Recent --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Pipeline Visual --}}
        <div class="card p-6 bg-white shadow-sm">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Sales Pipeline</h3>
            <div class="space-y-4">
                @php 
                    $stages = [
                        'new' => ['gray', 'New Leads', $pipeline['new'] ?? 0],
                        'contacted' => ['sky', 'Contacted', $pipeline['contacted'] ?? 0],
                        'site_visit' => ['amber', 'Site Visit', $pipeline['site_visit'] ?? 0],
                        'negotiation' => ['blue', 'Negotiation', $pipeline['negotiation'] ?? 0],
                        'booked' => ['green', 'Converted', $pipeline['booked'] ?? 0]
                    ];
                    $maxVal = max(array_sum($pipeline->toArray()) ?: 1, 1);
                @endphp
                @foreach($stages as $k => $info)
                    @php $percent = ($info[2] / $maxVal) * 100; @endphp
                    <div>
                        <div class="flex justify-between text-[10px] font-black uppercase tracking-widest mb-1.5">
                            <span class="text-gray-400">{{ $info[1] }}</span>
                            <span class="text-{{ $info[0] }}-600">{{ $info[2] }}</span>
                        </div>
                        <div class="h-2.5 bg-gray-50 rounded-full overflow-hidden flex shadow-inner">
                            <div class="h-full bg-{{ $info[0] }}-500 rounded-full transition-all duration-1000 shadow-lg" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Activities --}}
        <div class="card p-6 bg-white shadow-sm overflow-hidden">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Recent Activities</h3>
            <div class="space-y-4">
                @foreach($recentActivities as $a)
                    <div class="flex gap-4 p-3 rounded-2xl hover:bg-gray-50 transition-all border border-transparent hover:border-gray-100">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-bold text-gray-900 truncate">
                                <a href="{{ route('agent.leads.show', $a->lead_id) }}" class="hover:text-teal-600 transition-colors">{{ $a->lead->client_name ?? 'Client' }}</a>
                                <span class="text-gray-400 font-medium">· {{ $a->action }}</span>
                            </div>
                            <div class="text-[10px] text-gray-500 mt-0.5">{{ $a->description }} · {{ $a->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('performanceChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(20, 184, 166, 0.4)');
    gradient.addColorStop(1, 'rgba(20, 184, 166, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Revenue (₹L)',
                data: [12, 19, 15, 25, 22, 30],
                borderColor: '#14b8a6',
                borderWidth: 4,
                fill: true,
                backgroundColor: gradient,
                tension: 0.4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#14b8a6',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { font: { size: 10, weight: 'bold' } } },
                x: { grid: { display: false }, ticks: { font: { size: 10, weight: 'bold' } } }
            }
        }
    });
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #14b8a6; border-radius: 10px; }
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
</style>

@endsection
