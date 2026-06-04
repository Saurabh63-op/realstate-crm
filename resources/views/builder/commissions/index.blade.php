@extends('layouts.builder')
@section('page_title','Commissions')
@section('content')
<div class="card overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-gray-50 text-left text-xs text-gray-600 uppercase"><tr><th class="px-4 py-3">Agent</th><th>Booking</th><th>Client</th><th>%</th><th>Amount</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @foreach($commissions as $c)
        <tr class="border-t border-gray-100"><td class="px-4 py-3">{{ $c->agent->name ?? '—' }}</td><td class="font-mono text-xs">{{ $c->booking->booking_number ?? '—' }}</td><td>{{ $c->booking->lead->client_name ?? '—' }}</td><td>{{ $c->percentage }}%</td><td>₹{{ number_format($c->amount/100000,2) }}L</td><td><span class="badge bg-{{ $c->status==='paid'?'green':'amber' }}-100 text-{{ $c->status==='paid'?'green':'amber' }}-700">{{ $c->status }}</span></td><td>@if($c->status==='pending')<form method="POST" action="/builder/commissions/{{ $c->id }}/approve">@csrf<button class="btn btn-builder text-xs">Approve</button></form>@endif</td></tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $commissions->links() }}</div>
@endsection
