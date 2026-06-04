@extends('layouts.agent')
@section('page_title','My Performance')
@section('content')
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
  <div class="card p-4"><div class="text-xs text-gray-500">Leads</div><div class="text-2xl font-bold">{{ $stats['leads'] }}</div></div>
  <div class="card p-4"><div class="text-xs text-gray-500">Won</div><div class="text-2xl font-bold text-green-600">{{ $stats['won'] }}</div></div>
  <div class="card p-4"><div class="text-xs text-gray-500">Revenue</div><div class="text-2xl font-bold">₹{{ number_format($stats['revenue']/100000,1) }}L</div></div>
  <div class="card p-4"><div class="text-xs text-gray-500">Commission Pending</div><div class="text-2xl font-bold text-amber-600">₹{{ number_format($stats['commission_pending']/1000,1) }}K</div></div>
  <div class="card p-4"><div class="text-xs text-gray-500">Commission Paid</div><div class="text-2xl font-bold text-green-600">₹{{ number_format($stats['commission_paid']/1000,1) }}K</div></div>
</div>
<div class="card p-6">
  <h3 class="font-semibold mb-3">Recent Commissions</h3>
  <table class="w-full text-sm"><thead class="text-xs text-gray-500 text-left border-b"><tr><th class="py-2">Booking</th><th>Client</th><th>%</th><th>Amount</th><th>Status</th></tr></thead><tbody>
    @foreach($commissions as $c)
      <tr class="border-b border-gray-100"><td class="py-2 font-mono text-xs">{{ $c->booking->booking_number ?? '—' }}</td><td>{{ $c->booking->lead->client_name ?? '—' }}</td><td>{{ $c->percentage }}%</td><td>₹{{ number_format($c->amount/1000,1) }}K</td><td><span class="badge bg-{{ $c->status==='paid'?'green':'amber' }}-100 text-{{ $c->status==='paid'?'green':'amber' }}-700">{{ $c->status }}</span></td></tr>
    @endforeach
  </tbody></table>
</div>
@endsection
