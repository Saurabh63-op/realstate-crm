@extends('layouts.builder')
@section('page_title', 'Executive Dashboard')
@section('page_subtitle', 'Portfolio performance at a glance')
@section('content')

<div class="space-y-5">
    {{-- KPIs --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @php
            $admin_stats = [
                ['Portfolio Revenue', '₹' . number_format($stats['revenue']/100000, 1) . 'L', 'bg-indigo-50 text-indigo-700', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2'],
                ['Total Bookings', $stats['bookings'], 'bg-emerald-50 text-emerald-700', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['Lead Velocity', $stats['leads'], 'bg-amber-50 text-amber-700', 'M13 10V3L4 14h7v7l9-11h-7z'],
                ['Active Agents', $stats['agents'], 'bg-rose-50 text-rose-700', 'M17 20v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 12a4 4 0 100-8 4 4 0 000 8z'],
            ];
        @endphp
        @foreach($admin_stats as $s)
            <div class="stat-card p-5">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl {{ $s[2] }} flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $s[3] }}"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider truncate">{{ $s[0] }}</div>
                        <div class="text-[22px] font-extrabold text-gray-900 leading-tight">{{ $s[1] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Revenue --}}
        <div class="lg:col-span-2 card p-6">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h3 class="section-title">Revenue Performance</h3>
                    <p class="section-subtitle mt-0.5">Collection trend across all projects</p>
                </div>
                <div class="p-1 bg-gray-50 rounded-xl flex gap-1 shrink-0 border border-gray-100">
                    <button class="px-3 py-1.5 bg-white shadow-sm rounded-lg text-xs font-semibold text-gray-900">6 Months</button>
                    <button class="px-3 py-1.5 text-xs font-semibold text-gray-500 hover:text-gray-900">1 Year</button>
                </div>
            </div>
            <div class="h-72 relative"><canvas id="adminRevenueChart"></canvas></div>
        </div>

        {{-- Pipeline --}}
        <div class="card p-6 flex flex-col">
            <h3 class="section-title mb-5">Conversion Pipeline</h3>
            <div class="flex-1 space-y-5">
                @php
                    $pipeline_stages = [
                        ['New', $pipeline['new'] ?? 0, 'bg-gray-100', 'bg-gray-400'],
                        ['Contacted', $pipeline['contacted'] ?? 0, 'bg-blue-100', 'bg-blue-500'],
                        ['Site Visits', $stats['visits'], 'bg-amber-100', 'bg-amber-500'],
                        ['Bookings', $stats['bookings'], 'bg-emerald-100', 'bg-emerald-500'],
                    ];
                    $max = max($totalLeads, 1);
                @endphp
                @foreach($pipeline_stages as $stage)
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1.5">
                            <span class="text-gray-600">{{ $stage[0] }}</span>
                            <span class="text-gray-900">{{ $stage[1] }}</span>
                        </div>
                        <div class="h-2 {{ $stage[2] }} rounded-full overflow-hidden">
                            <div class="h-full {{ $stage[3] }} rounded-full transition-all duration-700" style="width: {{ ($stage[1]/$max)*100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 pt-5 border-t border-gray-100 text-center">
                <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Average conversion rate</div>
                <div class="text-3xl font-extrabold text-gray-900 mt-1">{{ number_format(($stats['bookings']/$max)*100, 1) }}%</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Agents --}}
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="section-title">Agent Performance</h3>
                <a href="{{ route('builder.agents.index') }}" class="text-xs font-semibold text-builder-700 hover:underline">View all</a>
            </div>
            <div class="space-y-2">
                @foreach($agents as $a)
                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="avatar-chip w-10 h-10 text-xs shrink-0">{{ $a->initials() }}</div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-gray-900 truncate">{{ $a->name }}</div>
                                <div class="text-xs text-gray-500">{{ $a->leads_count }} leads · {{ $a->bookings_count ?? 0 }} deals</div>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-sm font-bold text-emerald-600">₹{{ number_format(($a->bookings_sum_total_amount ?? 0)/100000, 1) }}L</div>
                            <div class="text-[11px] text-gray-500">Total value</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Activity --}}
        <div class="card p-6">
            <h3 class="section-title mb-4">Activity Stream</h3>
            <div class="space-y-1">
                @foreach($recentLeads as $l)
                    <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                        <div class="w-9 h-9 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-500 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-gray-900 truncate">{{ $l->client_name }}</div>
                            <div class="text-xs text-gray-500 truncate">{{ $l->agent->name ?? 'Unassigned' }} · {{ $l->property->name ?? 'Property' }}</div>
                        </div>
                        <div class="text-[11px] text-gray-500 shrink-0">{{ $l->created_at->diffForHumans() }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function () {
        const styles = getComputedStyle(document.body);
        const brand = styles.getPropertyValue('--brand').trim() || '#6d28d9';
        const grid = styles.getPropertyValue('--border-color').trim() || '#e6e8f0';
        const muted = styles.getPropertyValue('--text-muted').trim() || '#7c8397';
        const surface = styles.getPropertyValue('--bg-card').trim() || '#ffffff';

        const ctx = document.getElementById('adminRevenueChart').getContext('2d');
        const fill = ctx.createLinearGradient(0, 0, 0, 320);
        fill.addColorStop(0, brand + '55');
        fill.addColorStop(1, brand + '00');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue',
                    data: [45, 52, 38, 65, 48, 72],
                    borderColor: brand,
                    borderWidth: 2.5,
                    fill: true,
                    backgroundColor: fill,
                    tension: 0.38,
                    pointBackgroundColor: surface,
                    pointBorderColor: brand,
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
                    y: { border: { display: false }, grid: { color: grid }, ticks: { color: muted, font: { size: 11 } } },
                    x: { grid: { display: false }, ticks: { color: muted, font: { size: 11 } } }
                }
            }
        });
    })();
</script>

@endsection
