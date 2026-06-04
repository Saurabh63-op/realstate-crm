@extends('layouts.agent')
@section('content')
<div class="card p-6 mb-4">
  <div class="flex justify-between">
    <div>
      <div class="text-xs text-gray-500">Booking</div>
      <h2 class="text-2xl font-bold font-mono">{{ $booking->booking_number }}</h2>
      <p class="text-sm text-gray-600 mt-1">{{ $booking->property->name }} · Unit {{ $booking->unit->unit_number }}</p>
    </div>
    <div class="text-right">
      <div class="text-xs text-gray-500">Total / Paid</div>
      <div class="text-xl font-bold">₹{{ number_format($booking->total_amount/100000,2) }}L</div>
      <div class="text-sm text-green-600">Paid: ₹{{ number_format($booking->paid_amount/100000,2) }}L</div>
    </div>
  </div>
</div>
<div class="card p-6">
  <h3 class="font-semibold mb-3">Payment Schedule</h3>
  <table class="w-full text-sm"><thead class="text-xs text-gray-500 text-left border-b"><tr><th class="py-2">Milestone</th><th>Amount</th><th>Due</th><th>Paid</th><th>Status</th></tr></thead><tbody>
    @foreach($booking->payments as $p)
      <tr class="border-b border-gray-100"><td class="py-2 capitalize">{{ $p->milestone }}</td><td>₹{{ number_format($p->amount/100000,2) }}L</td><td>{{ $p->due_date->format('d M Y') }}</td><td>{{ $p->paid_date?->format('d M Y') ?? '—' }}</td><td><span class="badge bg-{{ $p->status==='paid'?'green':($p->status==='overdue'?'red':'amber') }}-100 text-{{ $p->status==='paid'?'green':($p->status==='overdue'?'red':'amber') }}-700">{{ $p->status }}</span></td></tr>
    @endforeach
  </tbody></table>
</div>
@endsection
