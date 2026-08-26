@extends('layouts.builder')
@section('page_title', 'Marketing Hub')
@section('content')

<div class="animate-fade-in space-y-6">
    {{-- MARKETING SUMMARY --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @php
            $m_stats = [
                ['Total Reach', $stats['total_reach'], 'bg-rose-50 text-rose-700', 'M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                ['Marketing Leads', $stats['marketing_leads'], 'bg-orange-50 text-orange-700', 'M13 10V3L4 14h7v7l9-11h-7z'],
                ['Avg. Conversion', $stats['conversion_rate'], 'bg-emerald-50 text-emerald-700', 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                ['Active Campaigns', $stats['active_campaigns'], 'bg-indigo-50 text-indigo-700', 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z'],
            ];
        @endphp
        @foreach($m_stats as $s)
            <div class="card p-5 border-0 shadow-sm bg-white group hover:shadow-lg transition-all overflow-hidden relative">
                <div class="absolute -right-2 -bottom-2 opacity-5 group-hover:scale-110 transition-transform text-rose-500">
                    <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $s[3] }}"/></svg>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl {{ $s[2] }} flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s[3] }}"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $s[0] }}</div>
                        <div class="text-2xl font-black text-gray-900">
                            {{ $s[1] }}
                            @if(in_array($s[0], ['Total Reach', 'Active Campaigns']))
                                <span class="text-[10px] font-bold text-gray-400 uppercase ml-1">(placeholder)</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- CAMPAIGN MANAGER --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6 bg-white shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Active Campaigns</h3>
                    <button class="btn btn-builder bg-rose-600 hover:bg-rose-700 text-xs py-2 px-4">+ New Campaign</button>
                </div>
                <div class="space-y-4">
                    @php
                        $campaigns = [
                            ['Summer Dream Homes', 'Facebook Ads', '842 Leads', '₹1.2L Spent', 'bg-blue-100 text-blue-700'],
                            ['Skyline Luxury Towers', 'Google Search', '312 Leads', '₹85K Spent', 'bg-orange-100 text-orange-700'],
                            ['Referral Bonanza', 'Internal', '125 Leads', '₹0 Spent', 'bg-emerald-100 text-emerald-700'],
                        ];
                    @endphp
                    @foreach($campaigns as $c)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 rounded-2xl border border-gray-100 hover:border-rose-200 transition-all group">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center text-rose-500 group-hover:bg-rose-50 transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055zM20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">{{ $c[0] }}</div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[10px] font-bold {{ $c[4] }} px-2 py-0.5 rounded-full">{{ $c[1] }}</span>
                                        <span class="text-[10px] text-gray-400 font-medium">Started 12 days ago</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 sm:mt-0 flex gap-8">
                                <div class="text-right">
                                    <div class="text-[10px] font-bold text-gray-400 uppercase">Leads</div>
                                    <div class="text-sm font-black text-gray-900">{{ $c[2] }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-[10px] font-bold text-gray-400 uppercase">Spend</div>
                                    <div class="text-sm font-black text-gray-900">{{ $c[3] }}</div>
                                </div>
                                <button class="p-2 text-gray-400 hover:text-rose-600 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg></button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- WHATSAPP CAMPAIGN TOOL --}}
            <div class="card p-6 bg-white shadow-sm border-l-4 border-emerald-500">
                <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <svg class="w-6 h-6 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.143c1.589.943 3.239 1.441 4.937 1.441 5.332 0 9.671-4.34 9.673-9.673 0-2.584-1.005-5.012-2.831-6.838-1.827-1.826-4.253-2.83-6.838-2.83-5.333 0-9.672 4.34-9.673 9.672.001 2.036.536 4.023 1.554 5.76l-.995 3.638 3.72-.976zm10.3-6.366c.328.164.545.243.585.31s.04.423-.125.889c-.165.467-.962.914-1.316.973-.355.059-.705.074-2.148-.485-1.443-.559-2.37-2.072-2.438-2.164-.067-.091-.548-.732-.548-1.41 0-.679.355-1.013.481-1.149.127-.135.276-.169.369-.169h.262c.093 0 .232-.035.362.277.132.312.457 1.112.497 1.193.041.082.068.176.013.284-.054.108-.082.176-.164.271-.082.095-.172.21-.247.284-.082.081-.168.17-.072.335.096.165.425.7.912 1.135.625.558 1.152.731 1.316.813.164.081.259.068.355-.041.095-.108.41-.479.52-.643.109-.164.218-.135.363-.081z"/></svg>
                    WhatsApp Outreach
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Target Audience</label>
                        <select class="form-input w-full">
                            <option>All New Leads (Last 7 Days)</option>
                            <option>In Negotiation Clients</option>
                            <option>Dead Leads (Re-engagement)</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Message Template</label>
                        <select class="form-input w-full">
                            <option>Summer Offer Introduction</option>
                            <option>Site Visit Invitation</option>
                            <option>Price Drop Alert</option>
                        </select>
                    </div>
                </div>
                <button class="mt-4 w-full py-3 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-100 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                    Launch Campaign
                </button>
            </div>
        </div>

        {{-- SIDEBAR: SOURCE DISTRIBUTION & REFERRALS --}}
        <div class="space-y-6">
            <div class="card p-6 bg-white shadow-sm">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6">Leads by Source</h3>
                <div class="h-48">
                    <canvas id="sourceChart"></canvas>
                </div>
            </div>

            <div class="card p-6 bg-white shadow-sm">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6">Referral Performance</h3>
                <div class="space-y-4">
                    @php
                        $referrals = [
                            ['Broker Hub', '42 Leads', '₹1.5L Comm.'],
                            ['Internal Sales', '18 Leads', '₹0 Comm.'],
                        ];
                    @endphp
                    @foreach($referrals as $r)
                        <div class="p-4 rounded-2xl bg-gray-50 flex flex-col gap-1 border border-transparent hover:border-rose-100 transition-all">
                            <div class="text-sm font-bold text-gray-900">{{ $r[0] }}</div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-bold text-rose-600 uppercase">{{ $r[1] }}</span>
                                <span class="text-[10px] font-bold text-gray-400">{{ $r[2] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="mt-6 w-full py-3 border-2 border-dashed border-gray-100 rounded-xl text-xs font-bold text-gray-400 hover:border-rose-200 hover:text-rose-600 transition-all uppercase tracking-widest">Manage Referral Codes</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const sctx = document.getElementById('sourceChart').getContext('2d');
    new Chart(sctx, {
        type: 'pie',
        data: {
            labels: ['Facebook', 'Google', 'WhatsApp', 'Organic'],
            datasets: [{
                data: [45, 25, 20, 10],
                backgroundColor: ['#f43f5e', '#fb923c', '#10b981', '#6366f1'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, font: { size: 10, weight: 'bold' } } } }
        }
    });
</script>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
    .form-input { border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 0.625rem 0.875rem; font-size: 0.875rem; transition: all 0.2s; }
</style>

@endsection
