@extends('layouts.agent')
@section('page_title', 'Lead Management')
@section('content')

<div class="space-y-6">
    {{-- STATS SECTION --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 animate-fade-in">
        @php
            $cards = [
                ['Total Leads', $stats['total'], 'bg-teal-50 text-teal-700', 'M17 20v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 12a4 4 0 100-8 4 4 0 000 8z'],
                ['New Leads', $stats['new'], 'bg-blue-50 text-blue-700', 'M13 10V3L4 14h7v7l9-11h-7z'],
                ['In Negotiation', $stats['negotiation'], 'bg-amber-50 text-amber-700', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                ['Booked/Won', $stats['booked'], 'bg-green-50 text-green-700', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
        @endphp
        @foreach($cards as $c)
            <div class="card p-5 border-0 shadow-sm hover:shadow-md transition-all group overflow-hidden relative">
                <div class="absolute -right-2 -bottom-2 opacity-5 group-hover:scale-110 transition-transform">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $c[3] }}"/></svg>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl {{ $c[2] }} flex items-center justify-center shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $c[3] }}"/></svg>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ $c[0] }}</div>
                        <div class="text-2xl font-black text-gray-900">{{ $c[1] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- LEFT COLUMN: LIST --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900">Lead Directory</h3>
                <a href="{{ route('agent.leads.create') }}" class="btn btn-agent shadow-lg shadow-teal-100 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Add New Lead
                </a>
            </div>

            {{-- SEARCH & FILTER --}}
            <form class="flex gap-2 p-2 bg-gray-100 rounded-xl">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 absolute left-3 top-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input name="search" value="{{ request('search') }}" placeholder="Search client name or phone..." class="w-full pl-10 pr-4 py-2 rounded-lg border-0 focus:ring-2 focus:ring-teal-500 text-sm shadow-inner">
                </div>
                <select name="status" class="rounded-lg border-0 text-sm focus:ring-2 focus:ring-teal-500 shadow-inner px-4">
                    <option value="">All Status</option>
                    @foreach(['new','contacted','site_visit','negotiation','booked','closed_won'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-agent px-6">Filter</button>
            </form>

            {{-- LEAD CARDS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($leads as $l)
                    <a href="{{ route('agent.leads.show', $l) }}" class="card p-5 group hover:border-teal-300 transition-all bg-white relative">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-500 to-teal-700 text-white flex items-center justify-center font-black text-lg shadow-lg group-hover:scale-110 transition-transform">
                                {{ $l->clientInitials() }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-gray-900 group-hover:text-teal-600 truncate transition-colors">{{ $l->client_name }}</div>
                                <div class="text-xs text-gray-400 font-medium mb-2">{{ $l->client_phone }}</div>
                                <div class="flex items-center gap-1.5 text-xs text-gray-500">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    {{ $l->property->name ?? 'Unassigned' }}
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="badge {{ $l->statusBadge() }} !rounded-md text-[10px] uppercase font-black tracking-tighter">{{ str_replace('_',' ',$l->status) }}</span>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-50 flex items-center justify-between">
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Added {{ $l->created_at->diffForHumans() }}</div>
                            <div class="flex -space-x-2">
                                <div class="w-6 h-6 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center text-[8px] font-bold text-gray-500 shadow-sm" title="Last Action">LT</div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-20 text-center card bg-gray-50 border-dashed border-2">
                        <p class="text-gray-500">No leads found matching your criteria.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">{{ $leads->links() }}</div>
        </div>

        {{-- RIGHT COLUMN: ANALYTICS & REMINDERS --}}
        <div class="space-y-6">
            {{-- STATUS CHART --}}
            <div class="card p-6 bg-white shadow-sm">
                <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055zM20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    Pipeline Status
                </h4>
                <div class="h-48 relative">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>

            {{-- UPCOMING REMINDERS --}}
            <div class="card p-6 bg-white shadow-sm">
                <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Upcoming Reminders
                </h4>
                <div class="space-y-4">
                    @forelse($reminders as $r)
                        <div class="group flex items-start gap-3 p-3 rounded-xl hover:bg-gray-50 transition-all border border-transparent hover:border-gray-100">
                            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex flex-col items-center justify-center">
                                <span class="text-[8px] font-black uppercase">{{ $r->followup_date->format('M') }}</span>
                                <span class="text-sm font-black">{{ $r->followup_date->format('d') }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-bold text-gray-900 truncate">{{ $r->lead->client_name }}</div>
                                <div class="text-[10px] text-gray-400 font-medium truncate italic">"{{ Str::limit($r->remarks, 30) }}"</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-xs text-gray-400 italic">No upcoming follow-ups.</div>
                    @endforelse
                </div>
                <a href="{{ route('agent.followups.index') }}" class="mt-4 block text-center text-[10px] font-bold text-teal-600 uppercase tracking-widest hover:underline">View All Schedule</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('statusChart').getContext('2d');
    const chartData = @json($statusChart);
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: chartData.map(d => d.status.replace('_', ' ').toUpperCase()),
            datasets: [{
                data: chartData.map(d => d.count),
                backgroundColor: [
                    '#14b8a6', '#0ea5e9', '#f59e0b', '#10b981', '#6366f1', '#ef4444'
                ],
                borderWidth: 0,
                cutout: '70%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 8, font: { size: 10, weight: 'bold' } } }
            }
        }
    });
</script>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
    .badge { padding: 2px 8px; border-radius: 4px; font-weight: 600; font-size: 10px; }
</style>

@endsection
