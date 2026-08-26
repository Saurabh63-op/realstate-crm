@extends('layouts.agent')
@section('page_title', 'Agent Operations Hub')
@section('content')

<div class="animate-slide-up space-y-8">
    {{-- OVERVIEW METRICS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        @php
            $agent_stats = [
                ['My Total Revenue', '₹' . number_format($stats['revenue']/100000, 1) . 'L', 'from-teal-600/30 to-emerald-600/30 text-teal-600 dark:text-teal-400 border-teal-500/30', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2'],
                ['Active Leads', $stats['leads'], 'from-blue-600/30 to-indigo-600/30 text-blue-600 dark:text-blue-400 border-blue-500/30', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM3 21v-1a7 7 0 0114 0v1'],
                ['Pending Visits', $stats['visits'], 'from-amber-600/30 to-orange-600/30 text-amber-600 dark:text-amber-400 border-amber-500/30', 'M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z'],
                ['Closed Deals', $stats['deals'], 'from-emerald-600/30 to-teal-600/30 text-emerald-600 dark:text-emerald-400 border-emerald-500/30', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
        @endphp
        @foreach($agent_stats as $s)
            <div class="cinematic-glass p-6 rounded-2xl relative overflow-hidden group hover:border-teal-500/50 hover:shadow-lg transition-all">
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
        {{-- PERFORMANCE CHART --}}
        <div class="lg:col-span-2 cinematic-glass p-8 rounded-3xl overflow-hidden relative">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-2xl font-extrabold text-gray-900 dark:text-white font-display tracking-tight">Personal Sales Trajectory</h3>
                    <p class="text-xs text-gray-500 dark:text-slate-400 font-semibold uppercase tracking-wider mt-1">Monthly closed deal volume & revenue tracking</p>
                </div>
                <div class="p-1.5 bg-gray-100 dark:bg-slate-900/80 border border-gray-200 dark:border-white/10 rounded-xl">
                    <span class="px-3 py-1 bg-teal-600/20 text-teal-700 dark:text-teal-300 border border-teal-500/30 rounded-lg text-xs font-bold">2026 Operations</span>
                </div>
            </div>
            <div class="h-72 relative">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>

        {{-- ACTION SCHEDULE --}}
        <div class="cinematic-glass p-6 rounded-3xl overflow-hidden flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200 dark:border-white/10">
                    <h3 class="text-lg font-extrabold text-gray-900 dark:text-white font-display">My Action Schedule</h3>
                    <span class="px-3 py-1 bg-amber-500/20 text-amber-600 dark:text-amber-300 border border-amber-500/30 rounded-full text-[10px] font-extrabold uppercase tracking-wider">{{ count($todayFollowups) }} Due Today</span>
                </div>
                <div class="space-y-3 max-h-[280px] overflow-y-auto pr-1">
                    @forelse($todayFollowups as $f)
                        <div class="group flex items-center gap-4 p-3.5 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/5 hover:border-teal-500/40 hover:bg-gray-100 dark:hover:bg-white/10 transition-all">
                            <div class="w-11 h-11 rounded-xl bg-teal-100 dark:bg-teal-500/20 border border-teal-200 dark:border-teal-500/30 flex flex-col items-center justify-center text-teal-700 dark:text-teal-300 font-display shadow-sm group-hover:scale-105 transition-transform">
                                <span class="text-[8px] font-extrabold uppercase leading-none">{{ $f->followup_date->format('M') }}</span>
                                <span class="text-base font-extrabold leading-none mt-0.5">{{ $f->followup_date->format('d') }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-bold text-gray-900 dark:text-white truncate group-hover:text-teal-600 dark:group-hover:text-teal-300 transition-colors">{{ $f->lead->client_name ?? 'Client' }}</div>
                                <div class="text-xs text-gray-500 dark:text-slate-400 font-medium flex items-center gap-1 mt-0.5">
                                    <svg class="w-3.5 h-3.5 text-teal-500 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $f->followup_date->format('h:i A') }} · {{ ucfirst($f->type) }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <div class="w-14 h-14 bg-teal-100 dark:bg-teal-500/10 border border-teal-200 dark:border-teal-500/20 rounded-2xl flex items-center justify-center mx-auto mb-3 text-teal-600 dark:text-teal-400">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-slate-400 font-semibold">All tasks completed for today!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        {{-- Recent Activities --}}
        <div class="cinematic-glass p-6 rounded-3xl overflow-hidden">
            <h3 class="text-lg font-extrabold text-white font-display mb-6 pb-4 border-b border-white/10">Recent Client Interactions</h3>
            <div class="space-y-3">
                @foreach($recentActivities as $a)
                    <div class="flex gap-4 p-3.5 rounded-2xl bg-white/5 border border-white/5 hover:border-teal-500/40 transition-all">
                        <div class="w-10 h-10 rounded-xl bg-teal-500/20 border border-teal-500/30 text-teal-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-bold text-white truncate">
                                <a href="{{ route('agent.leads.show', $a->lead_id) }}" class="hover:text-teal-300 transition-colors">{{ $a->lead->client_name ?? 'Client' }}</a>
                                <span class="text-slate-400 font-medium">· {{ $a->action }}</span>
                            </div>
                            <div class="text-xs text-slate-400 mt-0.5">{{ $a->description }} · {{ $a->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('performanceChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(45, 212, 191, 0.45)');
        gradient.addColorStop(1, 'rgba(45, 212, 191, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue (₹L)',
                    data: [12, 19, 15, 25, 22, 30],
                    borderColor: '#2dd4bf',
                    borderWidth: 4,
                    fill: true,
                    backgroundColor: gradient,
                    tension: 0.4,
                    pointBackgroundColor: '#0b0f19',
                    pointBorderColor: '#2dd4bf',
                    pointBorderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { color: 'rgba(255, 255, 255, 0.06)' }, 
                        ticks: { color: '#94a3b8', font: { size: 11, weight: 'bold' } } 
                    },
                    x: { 
                        grid: { display: false }, 
                        ticks: { color: '#94a3b8', font: { size: 11, weight: 'bold' } } 
                    }
                }
            }
        });
    });
</script>

@endsection

