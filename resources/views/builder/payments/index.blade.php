@extends('layouts.builder')
@section('title', 'Payments & Ledger')
@section('page_title', 'Payments & Ledger')

@section('content')
<div class="space-y-6">
    
    {{-- STEP 1 & 2 Header --}}
    @if(!request('booking_id'))
    <div class="card p-6 shadow-sm bg-white border-t-4 border-builder-500">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="text-xl font-bold text-gray-900">
                    @if(request('property_id'))
                        Clients in {{ $properties->find(request('property_id'))->name }}
                    @else
                        Select Property Ledger
                    @endif
                </h3>
                <p class="text-sm text-gray-500">Browse properties to view associated client payments</p>
            </div>
            
            <form action="{{ route('builder.payments.index') }}" method="GET" class="flex gap-2">
                <select name="property_id" onchange="this.form.submit()" class="form-input rounded-lg border-gray-300 focus:ring-builder-500 focus:border-builder-500 min-w-[250px]">
                    <option value="">-- Select Property --</option>
                    @foreach($properties as $p)
                        <option value="{{ $p->id }}" {{ request('property_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
                @if(request('property_id'))
                    <a href="{{ route('builder.payments.index') }}" class="btn btn-outline">Clear</a>
                @endif
            </form>
        </div>
    </div>
    @endif

    {{-- STEP 2: CLIENT CARDS --}}
    @if(request('property_id') && !request('booking_id'))
    
    {{-- Property Analytics Dashboard --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="card p-6 bg-white shadow-sm border-l-4 border-blue-500">
            <div class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">Expected Revenue</div>
            <div class="text-2xl font-black text-gray-900">₹{{ number_format($propertyStats['expected'], 0) }}</div>
        </div>
        <div class="card p-6 bg-white shadow-sm border-l-4 border-builder-500">
            <div class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">Total Collected</div>
            <div class="text-2xl font-black text-builder-600">₹{{ number_format($propertyStats['collected'], 0) }}</div>
        </div>
        <div class="card p-6 bg-white shadow-sm border-l-4 border-red-500">
            <div class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">Total Outstanding</div>
            <div class="text-2xl font-black text-red-600">₹{{ number_format($propertyStats['outstanding'], 0) }}</div>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="flex flex-col md:flex-row gap-4 mb-4">
        <form action="{{ route('builder.payments.index') }}" method="GET" class="flex-1 flex gap-2">
            <input type="hidden" name="property_id" value="{{ request('property_id') }}">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search client name, phone or unit..." class="form-input flex-1">
            <button type="submit" class="btn btn-builder px-6">Search</button>
            @if(request('search'))
                <a href="{{ route('builder.payments.index', ['property_id' => request('property_id')]) }}" class="btn btn-outline">Clear</a>
            @endif
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in">
        @forelse($clients as $c)
            <a href="{{ route('builder.payments.index', ['booking_id' => $c->id]) }}" class="group">
                <div class="card p-5 hover:shadow-xl transition-all border-l-4 {{ $c->balance <= 0 ? 'border-green-500' : ($c->paid_amount > 0 ? 'border-amber-500' : 'border-red-500') }} bg-white">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h4 class="font-bold text-gray-900 group-hover:text-builder-600 transition-colors">{{ $c->lead->client_name }}</h4>
                            <p class="text-xs text-gray-500">Unit: {{ $c->unit->unit_number ?? 'N/A' }}</p>
                        </div>
                        <span class="badge {{ $c->balance <= 0 ? 'bg-green-100 text-green-700' : ($c->paid_amount > 0 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                            {{ $c->balance <= 0 ? 'Paid' : ($c->paid_amount > 0 ? 'Partial' : 'Pending') }}
                        </span>
                    </div>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-500">Total Deal</span>
                            <span class="font-bold text-gray-900">₹{{ number_format($c->total_amount, 0) }}</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-500">Paid</span>
                            <span class="font-bold text-green-600">₹{{ number_format($c->paid_amount, 0) }}</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-500">Balance</span>
                            <span class="font-bold text-red-600">₹{{ number_format($c->balance, 0) }}</span>
                        </div>
                    </div>

                    <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-builder-500 h-full transition-all" style="width: {{ $c->payment_progress }}%"></div>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full py-20 text-center card bg-gray-50 border-dashed border-2">
                <p class="text-gray-500">No clients found matching your criteria.</p>
            </div>
        @endforelse
    </div>
    
    <div class="mt-4">
        @if($clients instanceof \Illuminate\Pagination\LengthAwarePaginator)
            {{ $clients->links() }}
        @endif
    </div>

    {{-- STEP 1: PROPERTY LIST (When nothing selected) --}}
    @elseif(!request('property_id') && !request('booking_id'))
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in">
        @foreach($properties as $p)
        <a href="{{ route('builder.payments.index', ['property_id' => $p->id]) }}" class="group">
            <div class="card p-6 bg-white hover:shadow-xl transition-all border-b-4 border-transparent hover:border-builder-500 text-center">
                <div class="w-16 h-16 bg-builder-50 rounded-2xl flex items-center justify-center text-builder-600 mx-auto mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h4 class="font-bold text-gray-900 text-lg mb-1">{{ $p->name }}</h4>
                <p class="text-sm text-gray-500">{{ $p->location }}</p>
                <div class="mt-4 pt-4 border-t border-gray-50 flex items-center justify-center text-builder-600 text-sm font-bold">
                    View Clients 
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @endif

    {{-- STEP 3: DETAILED LEDGER --}}
    @if(request('booking_id') && $selectedBooking)
    <div class="animate-fade-in space-y-6">
        {{-- Back Navigation --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('builder.payments.index', ['property_id' => $selectedBooking->property_id]) }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-600 hover:text-builder-600 transition-colors bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Clients
            </a>
            
            <div class="flex gap-2">
                <button type="button" onclick="document.getElementById('recordModal').classList.remove('hidden'); document.getElementById('recordModal').classList.add('flex');" class="btn btn-builder shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Record Payment
                </button>
                <a href="{{ route('builder.payments.ledger_pdf', $selectedBooking) }}" class="btn btn-outline bg-white shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    PDF
                </a>
                <a href="{{ route('builder.payments.export_csv', $selectedBooking) }}" class="btn btn-outline bg-white shadow-sm flex items-center gap-2 text-green-600 border-green-200 hover:bg-green-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    CSV
                </a>
            </div>
        </div>

        {{-- Client Summary Card --}}
        <div class="card p-8 shadow-xl bg-white relative overflow-hidden">
            <div class="absolute top-0 right-0 p-6 opacity-5">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/></svg>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-1 border-r border-gray-100 pr-8">
                    <div class="w-20 h-20 bg-builder-100 text-builder-700 rounded-2xl flex items-center justify-center text-3xl font-black mb-4">
                        {{ $selectedBooking->lead->clientInitials() }}
                    </div>
                    <h3 class="text-2xl font-black text-gray-900">{{ $selectedBooking->lead->client_name }}</h3>
                    <p class="text-gray-500 font-medium">{{ $selectedBooking->property->name }} · {{ $selectedBooking->unit->unit_number ?? 'N/A' }}</p>
                </div>
                
                <div class="md:col-span-3">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                        <div>
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Deal</div>
                            <div class="text-2xl font-black text-gray-900">₹{{ number_format($selectedBooking->total_amount, 2) }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Amount Paid</div>
                            <div class="text-2xl font-black text-green-600">₹{{ number_format($selectedBooking->paid_amount, 2) }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Balance Due</div>
                            <div class="text-2xl font-black text-red-600">₹{{ number_format($selectedBooking->balance, 2) }}</div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-gray-500">Payment Completion</span>
                            <span class="text-xs font-black text-builder-600">{{ number_format($selectedBooking->payment_progress, 1) }}%</span>
                        </div>
                        <div class="h-3 bg-gray-100 rounded-full overflow-hidden flex shadow-inner">
                            <div class="h-full bg-gradient-to-r from-builder-400 to-builder-600 rounded-full transition-all duration-1000" style="width: {{ $selectedBooking->payment_progress }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ledger Timeline Table --}}
        <div class="card shadow-xl overflow-hidden bg-white border-0">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                <h4 class="font-bold text-gray-900">Transaction History</h4>
                <span class="px-3 py-1 bg-white border border-gray-200 rounded-full text-xs font-bold text-gray-600 shadow-sm">{{ $selectedBooking->payments->count() }} Payments</span>
            </div>
            <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Details</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Date</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Method & Txn</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Amount (₹)</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @php $runningPaid = 0; @endphp
                    @foreach($selectedBooking->payments as $p)
                        @if($p->status == 'paid') @php $runningPaid += $p->amount; @endphp @endif
                        <tr class="hover:bg-builder-50/30 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $p->invoice_number ?: 'Pending' }}</div>
                                <div class="text-[10px] text-gray-400 uppercase font-medium">{{ $p->milestone ?: 'Installment' }}</div>
                                @if($p->remarks)
                                    <div class="text-[10px] text-gray-500 italic mt-1 max-w-[150px] truncate" title="{{ $p->remarks }}">{{ $p->remarks }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                @if($p->status == 'paid')
                                    {{ $p->paid_date ? $p->paid_date->format('d M, Y') : 'N/A' }}
                                @else
                                    <span class="text-xs text-gray-400">Due: {{ $p->due_date ? $p->due_date->format('d M, Y') : 'N/A' }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($p->status == 'paid')
                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-[10px] font-black tracking-tight">{{ strtoupper($p->payment_method) }}</span>
                                    <div class="text-[10px] font-mono text-gray-400 mt-1">{{ $p->transaction_id ?: '—' }}</div>
                                @else
                                    <span class="text-xs text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-black {{ $p->status == 'paid' ? 'text-builder-600' : 'text-gray-900' }}">₹{{ number_format($p->amount, 2) }}</div>
                                @if($p->status == 'paid')
                                    <div class="text-[10px] text-gray-400">Bal: ₹{{ number_format($selectedBooking->total_amount - $runningPaid, 0) }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($p->status == 'paid')
                                    @if($p->is_verified)
                                        <span class="badge bg-green-100 text-green-700 !px-2 !py-0.5 text-[10px]">Verified</span>
                                    @else
                                        <span class="badge bg-yellow-100 text-yellow-700 !px-2 !py-0.5 text-[10px]">Pending Verification</span>
                                    @endif
                                @else
                                    <span class="badge bg-gray-100 text-gray-600 !px-2 !py-0.5 text-[10px]">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    @if($p->status == 'paid' && !$p->is_verified)
                                        <form action="{{ route('builder.payments.verify', $p) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="p-2 bg-white border border-gray-100 text-green-500 hover:text-green-700 hover:border-green-100 rounded-lg shadow-sm" title="Verify Payment">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                    @if($p->status == 'paid')
                                        @if($p->proof_path)
                                        <a href="/storage/{{ $p->proof_path }}" target="_blank" class="p-2 bg-white border border-gray-100 text-blue-500 hover:text-blue-700 hover:border-blue-100 rounded-lg shadow-sm" title="View Proof">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        @endif
                                        <a href="{{ route('builder.payments.invoice', $p) }}" class="p-2 bg-white border border-gray-100 text-gray-400 hover:text-builder-600 hover:border-builder-100 rounded-lg shadow-sm" title="Download Receipt">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/></svg>
                                        </a>
                                    @else
                                        @php
                                            $msg = urlencode("Hi {$selectedBooking->lead->client_name}, this is a gentle reminder for your pending payment of Rs. {$p->amount} towards {$selectedBooking->property->name} due on {$p->due_date->format('d M, Y')}. Please clear it at the earliest.");
                                        @endphp
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$selectedBooking->lead->client_phone) }}?text={{ $msg }}" target="_blank" class="p-2 bg-white border border-gray-100 text-green-500 hover:bg-green-50 rounded-lg shadow-sm" title="Send Reminder">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.143c1.589.943 3.239 1.441 4.937 1.441 5.332 0 9.671-4.34 9.673-9.673 0-2.584-1.005-5.012-2.831-6.838-1.827-1.826-4.253-2.83-6.838-2.83-5.333 0-9.672 4.34-9.673 9.672.001 2.036.536 4.023 1.554 5.76l-.995 3.638 3.72-.976zm10.3-6.366c.328.164.545.243.585.31s.04.423-.125.889c-.165.467-.962.914-1.316.973-.355.059-.705.074-2.148-.485-1.443-.559-2.37-2.072-2.438-2.164-.067-.091-.548-.732-.548-1.41 0-.679.355-1.013.481-1.149.127-.135.276-.169.369-.169h.262c.093 0 .232-.035.362.277.132.312.457 1.112.497 1.193.041.082.068.176.013.284-.054.108-.082.176-.164.271-.082.095-.172.21-.247.284-.082.081-.168.17-.072.335.096.165.425.7.912 1.135.625.558 1.152.731 1.316.813.164.081.259.068.355-.041.095-.108.41-.479.52-.643.109-.164.218-.135.363-.081z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
    </div>

    {{-- Record Payment Modal --}}
    <div id="recordModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg animate-fade-in">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900">Record Payment</h3>
                <button type="button" onclick="document.getElementById('recordModal').classList.add('hidden'); document.getElementById('recordModal').classList.remove('flex');" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            <form action="{{ route('builder.payments.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="booking_id" value="{{ $selectedBooking->id }}">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="label">Amount (₹)</label>
                        <input type="number" name="amount" required step="0.01" class="form-input w-full" placeholder="0.00">
                    </div>
                    <div>
                        <label class="label">Mode</label>
                        <select name="payment_method" class="form-input w-full">
                            <option value="UPI">UPI</option>
                            <option value="NEFT">NEFT</option>
                            <option value="cheque">Cheque</option>
                            <option value="cash">Cash</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Date</label>
                        <input type="date" name="paid_date" required value="{{ date('Y-m-d') }}" class="form-input w-full">
                    </div>
                    <div class="md:col-span-2">
                        <label class="label">Transaction ID / Reference #</label>
                        <input type="text" name="transaction_id" class="form-input w-full" placeholder="e.g. UTR Number">
                    </div>
                    <div class="md:col-span-2">
                        <label class="label">Payment Proof (Screenshot/Receipt)</label>
                        <input type="file" name="proof" class="form-input w-full" accept="image/*,.pdf">
                    </div>
                    <div class="md:col-span-2">
                        <label class="label">Remarks / Notes</label>
                        <textarea name="remarks" rows="2" class="form-input w-full text-sm" placeholder="Any additional notes..."></textarea>
                    </div>
                    <div class="md:col-span-2 flex items-center gap-2 mt-2">
                        <input type="checkbox" name="is_verified" id="is_verified" value="1" class="w-4 h-4 text-builder-600 border-gray-300 rounded focus:ring-builder-500">
                        <label for="is_verified" class="text-sm font-bold text-gray-700">Mark as Verified immediately</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-builder w-full py-3 mt-4 shadow-builder-100 shadow-xl">Save Payment Record</button>
            </form>
        </div>
    </div>
    @endif
</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
    .form-input { border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 0.625rem 0.875rem; font-size: 0.875rem; transition: all 0.2s; }
    .form-input:focus { border-color: #9333ea; ring: 4px rgba(147, 51, 234, 0.1); outline: none; }
    .label { display: block; font-size: 0.75rem; font-weight: 700; color: #4b5563; margin-bottom: 0.375rem; text-transform: uppercase; letter-spacing: 0.025em; }
    .badge { padding: 4px 12px; border-radius: 9999px; font-weight: 700; font-size: 10px; }
</style>
@endsection
