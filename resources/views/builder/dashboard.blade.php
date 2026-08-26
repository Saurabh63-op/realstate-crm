@extends('layouts.builder')
@section('page_title', 'Master Executive Dashboard')
@section('content')

<div class="animate-slide-up space-y-8">
    {{-- MASTER STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        @php
            $admin_stats = [
                ['Portfolio Revenue', '₹' . number_format($stats['revenue']/100000, 1) . 'L', 'from-purple-600/30 to-indigo-600/30 text-purple-600 dark:text-purple-400 border-purple-500/30', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2'],
                ['Total Bookings', $stats['bookings'], 'from-emerald-600/30 to-teal-600/30 text-emerald-600 dark:text-emerald-400 border-emerald-500/30', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['Lead Velocity', $stats['leads'], 'from-amber-600/30 to-orange-600/30 text-amber-600 dark:text-amber-400 border-amber-500/30', 'M13 10V3L4 14h7v7l9-11h-7z'],
                ['Active Agents', $stats['agents'], 'from-rose-600/30 to-pink-600/30 text-rose-600 dark:text-rose-400 border-rose-500/30', 'M17 20v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 12a4 4 0 100-8 4 4 0 000 8z'],
            ];
        @endphp
        @foreach($admin_stats as $s)
            <div class="cinematic-glass p-6 rounded-2xl relative overflow-hidden group hover:border-purple-500/50 hover:shadow-lg transition-all">
                <div class="absolute -right-2 -bottom-2 opacity-5 text-purple-500 group-hover:scale-110 transition-transform">
                    <svg class="w-28 h-28" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $s[3] }}"/></svg>
                </div>
                <div class="flex items-center gap-4 relative z-10">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $s[2] }} border flex items-center justify-center shadow-sm">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s[3] }}"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-extrabold text-gray-500 dark:text-slate-400 uppercase tracking-widest">{{ $s[0] }}</div>
                        <div class="text-3xl font-extrabold text-gray-900 dark:text-white font-display mt-0.5 tracking-tight">{{ $s[1] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- EXECUTIVE CHART --}}
        <div class="lg:col-span-2 cinematic-glass p-8 rounded-3xl overflow-hidden relative">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-2xl font-extrabold text-gray-900 dark:text-white font-display tracking-tight">Global Revenue Performance</h3>
                    <p class="text-xs text-gray-500 dark:text-slate-400 font-semibold uppercase tracking-wider mt-1">Real-time collection trends across all active developments</p>
                </div>
                <div class="p-1.5 bg-gray-100 dark:bg-slate-900/80 border border-gray-200 dark:border-white/10 rounded-xl flex gap-1">
                    <button class="px-4 py-1.5 bg-purple-600/20 border border-purple-500/40 shadow-sm rounded-lg text-xs font-bold text-purple-700 dark:text-purple-300">6 Months</button>
                    <button class="px-4 py-1.5 text-xs font-bold text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white transition-colors">1 Year</button>
                </div>
            </div>
            <div class="h-80 relative">
                <canvas id="adminRevenueChart"></canvas>
            </div>
        </div>

        {{-- PIPELINE FUNNEL --}}
        <div class="cinematic-glass p-8 rounded-3xl flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-gray-900 dark:text-white font-display uppercase tracking-wider mb-6 pb-3 border-b border-gray-200 dark:border-white/10">Conversion Pipeline</h3>
                <div class="space-y-5">
                    @php
                        $pipeline_stages = [
                            ['New Leads', $pipeline['new'] ?? 0, 'bg-slate-200 dark:bg-slate-700', 'text-gray-600 dark:text-slate-300', 'from-slate-500 to-slate-400'],
                            ['Contacted', $pipeline['contacted'] ?? 0, 'bg-blue-100 dark:bg-blue-900/50', 'text-blue-600 dark:text-blue-400', 'from-blue-600 to-indigo-500'],
                            ['Site Visits', $stats['visits'], 'bg-amber-100 dark:bg-amber-900/50', 'text-amber-600 dark:text-amber-400', 'from-amber-500 to-orange-500'],
                            ['Closed Bookings', $stats['bookings'], 'bg-emerald-100 dark:bg-emerald-900/50', 'text-emerald-600 dark:text-emerald-400', 'from-emerald-500 to-teal-400'],
                        ];
                        $max = max($totalLeads, 1);
                    @endphp
                    @foreach($pipeline_stages as $stage)
                        <div class="relative">
                            <div class="flex justify-between text-xs font-bold uppercase mb-1.5">
                                <span class="text-gray-500 dark:text-slate-400">{{ $stage[0] }}</span>
                                <span class="{{ $stage[3] }}">{{ $stage[1] }}</span>
                            </div>
                            <div class="h-3.5 bg-gray-100 dark:bg-slate-900/80 border border-gray-200 dark:border-white/10 rounded-full overflow-hidden p-0.5 shadow-inner">
                                <div class="h-full bg-gradient-to-r {{ $stage[4] }} rounded-full shadow-lg transition-all duration-1000" style="width: {{ min(100, max(8, ($stage[1]/$max)*100)) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-white/10 text-center">
                <div class="text-[10px] font-extrabold text-gray-500 dark:text-slate-400 uppercase tracking-widest mb-1">Lead-to-Booking Conversion</div>
                <div class="text-4xl font-extrabold text-purple-600 dark:text-purple-400 font-display tracking-tight">{{ number_format(($stats['bookings']/$max)*100, 1) }}%</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- TOP AGENTS --}}
        <div class="cinematic-glass p-6 rounded-3xl overflow-hidden">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200 dark:border-white/10">
                <h3 class="text-lg font-extrabold text-gray-900 dark:text-white font-display">Top Performing Agents</h3>
                <a href="{{ route('builder.agents.index') }}" class="text-xs font-bold text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 uppercase tracking-wider">View All Network</a>
            </div>
            <div class="space-y-3">
                @foreach($agents as $a)
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/5 hover:border-purple-500/40 hover:bg-purple-50/50 dark:hover:bg-white/10 transition-all group">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-purple-100 dark:bg-purple-600/30 border border-purple-200 dark:border-purple-500/30 flex items-center justify-center font-extrabold text-purple-700 dark:text-white font-display shadow-sm">
                                {{ $a->initials() }}
                            </div>
                            <div>
                                <div class="text-base font-bold text-gray-900 dark:text-white group-hover:text-purple-600 dark:group-hover:text-purple-300 transition-colors">{{ $a->name }}</div>
                                <div class="text-[11px] text-gray-500 dark:text-slate-400 font-semibold">{{ $a->leads_count }} Active Leads · {{ $a->bookings_count ?? 0 }} Closed Deals</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-base font-extrabold text-emerald-600 dark:text-emerald-400 font-display">₹{{ number_format(($a->bookings_sum_total_amount ?? 0)/100000, 1) }}L</div>
                            <div class="text-[10px] text-gray-400 dark:text-slate-400 font-bold uppercase">Volume</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- RECENT DEALS --}}
        <div class="cinematic-glass p-6 rounded-3xl overflow-hidden">
            <h3 class="text-lg font-extrabold text-gray-900 dark:text-white font-display mb-6 pb-4 border-b border-gray-200 dark:border-white/10">Master Activity Stream</h3>
            <div class="space-y-3">
                @foreach($recentLeads as $l)
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/5 hover:border-indigo-500/40 transition-all group">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-500/10 border border-purple-200 dark:border-purple-500/20 flex items-center justify-center text-purple-600 dark:text-purple-400 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-bold text-gray-900 dark:text-white truncate">{{ $l->client_name }}</div>
                            <div class="text-xs text-gray-500 dark:text-slate-400 truncate">Assigned to {{ $l->agent->name ?? 'Unassigned' }} · {{ $l->property->name ?? 'Property' }}</div>
                        </div>
                        <div class="text-[11px] font-semibold text-gray-400 dark:text-slate-400">{{ $l->created_at->diffForHumans() }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const actx = document.getElementById('adminRevenueChart').getContext('2d');
        const grad = actx.createLinearGradient(0, 0, 0, 320);
        grad.addColorStop(0, 'rgba(147, 51, 234, 0.35)');
        grad.addColorStop(1, 'rgba(147, 51, 234, 0.0)');

        new Chart(actx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue Growth',
                    data: [45, 52, 38, 65, 48, 72],
                    borderColor: '#9333ea',
                    borderWidth: 4,
                    fill: true,
                    backgroundColor: grad,
                    tension: 0.4,
                    pointBackgroundColor: '#9333ea',
                    pointBorderColor: '#ffffff',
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
                    y: { 
                        grid: { color: 'rgba(148, 163, 184, 0.15)' }, 
                        ticks: { font: { size: 11, weight: 'bold' } } 
                    },
                    x: { 
                        grid: { display: false }, 
                        ticks: { font: { size: 11, weight: 'bold' } } 
                    }
                }
            }
        });
    });
</script>

@endsection


