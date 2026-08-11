@extends('layouts.agent')
@section('page_title', 'My Dashboard')
@section('page_subtitle', 'Pipeline, schedule and earnings')
@section('content')

<div class="space-y-5">
    {{-- KPIs --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @php
            $stats_cards = [
                ['Portfolio Revenue', '₹' . number_format($stats['revenue']/100000, 2) . 'L', 'bg-teal-50 text-teal-700', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2'],
                ['Active Bookings', $stats['bookings'], 'bg-blue-50 text-blue-700', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ['Earned Commission', '₹' . number_format($stats['revenue'] * 0.02 / 1000, 1) . 'K', 'bg-purple-50 text-purple-700', 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                ['My Leads', $stats['leads'], 'bg-amber-50 text-amber-700', 'M17 20v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 12a4 4 0 100-8 4 4 0 000 8z'],
            ];
        @endphp
        @foreach($stats_cards as $c)
            <div class="stat-card p-5">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl {{ $c[2] }} flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $c[3] }}"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider truncate">{{ $c[0] }}</div>
                        <div class="text-[22px] font-extrabold text-gray-900 leading-tight">{{ $c[1] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Performance --}}
        <div class="lg:col-span-2 card p-6">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h3 class="section-title">Sales Performance</h3>
                    <p class="section-subtitle mt-0.5">Revenue growth over the last 6 months</p>
                </div>
                <select class="input max-w-[10rem] text-xs">
                    <option>Last 6 months</option>
                    <option>This year</option>
                </select>
            </div>
            <div class="h-72 relative"><canvas id="performanceChart"></canvas></div>
        </div>

        {{-- Schedule --}}
        <div class="card p-6 flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h3 class="section-title">My Schedule</h3>
                <span class="pill">{{ count($todayFollowups) }} today</span>
            </div>
            <div class="flex-1 space-y-2 max-h-[19rem] overflow-y-auto pr-1">
                @forelse($todayFollowups as $f)
                    <div class="flex items-start gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                        <div class="w-10 h-10 rounded-xl bg-gray-50 border border-gray-100 flex flex-col items-center justify-center shrink-0">
                            <span class="text-[10px] font-semibold text-gray-500 uppercase leading-none">{{ $f->followup_date->format('M') }}</span>
                            <span class="text-sm font-bold text-gray-900 leading-none mt-0.5">{{ $f->followup_date->format('d') }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-gray-900 truncate">{{ $f->lead->client_name ?? 'Unknown' }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $f->followup_date->format('h:i A') }} · {{ ucfirst($f->type) }}</div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <div class="w-12 h-12 bg-gray-50 border border-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="text-xs text-gray-500">All caught up — nothing scheduled today.</p>
                    </div>
                @endforelse
            </div>
            <a href="{{ route('agent.followups.index') }}" class="btn btn-outline w-full mt-4">Full schedule</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Pipeline --}}
        <div class="card p-6">
            <h3 class="section-title mb-5">Sales Pipeline</h3>
            <div class="space-y-4">
                @php
                    $stages = [
                        'new' => ['bg-gray-400', 'New Leads', $pipeline['new'] ?? 0],
                        'contacted' => ['bg-sky-500', 'Contacted', $pipeline['contacted'] ?? 0],
                        'site_visit' => ['bg-amber-500', 'Site Visit', $pipeline['site_visit'] ?? 0],
                        'negotiation' => ['bg-blue-500', 'Negotiation', $pipeline['negotiation'] ?? 0],
                        'booked' => ['bg-emerald-500', 'Converted', $pipeline['booked'] ?? 0],
                    ];
                    $maxVal = max(array_sum($pipeline->toArray()) ?: 1, 1);
                @endphp
                @foreach($stages as $info)
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1.5">
                            <span class="text-gray-600">{{ $info[1] }}</span>
                            <span class="text-gray-900">{{ $info[2] }}</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $info[0] }} rounded-full transition-all duration-700" style="width: {{ ($info[2] / $maxVal) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Activities --}}
        <div class="card p-6">
            <h3 class="section-title mb-4">Recent Activity</h3>
            <div class="space-y-1">
                @foreach($recentActivities as $a)
                    <div class="flex gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                        <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm text-gray-900 truncate">
                                <a href="{{ route('agent.leads.show', $a->lead_id) }}" class="font-semibold hover:underline">{{ $a->lead->client_name ?? 'Client' }}</a>
                                <span class="text-gray-500">· {{ $a->action }}</span>
                            </div>
                            <div class="text-xs text-gray-500 mt-0.5 truncate">{{ $a->description }} · {{ $a->created_at->diffForHumans() }}</div>
                        </div>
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
        const brand = styles.getPropertyValue('--brand').trim() || '#0d9488';
        const grid = styles.getPropertyValue('--border-color').trim() || '#e6e8f0';
        const muted = styles.getPropertyValue('--text-muted').trim() || '#7c8397';
        const surface = styles.getPropertyValue('--bg-card').trim() || '#ffffff';

        const ctx = document.getElementById('performanceChart').getContext('2d');
        const fill = ctx.createLinearGradient(0, 0, 0, 320);
        fill.addColorStop(0, brand + '55');
        fill.addColorStop(1, brand + '00');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue (₹L)',
                    data: [12, 19, 15, 25, 22, 30],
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
                    y: { beginAtZero: true, border: { display: false }, grid: { color: grid }, ticks: { color: muted, font: { size: 11 } } },
                    x: { grid: { display: false }, ticks: { color: muted, font: { size: 11 } } }
                }
            }
        });
    })();
</script>

@endsection
