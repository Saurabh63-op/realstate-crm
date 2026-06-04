@extends('layouts.builder')
@section('page_title','Site Visits')
@section('content')
<div class="card overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-gray-50 text-left text-xs text-gray-600 uppercase"><tr><th class="px-4 py-3">Date</th><th>Client</th><th>Property</th><th>Agent</th><th>Status</th></tr></thead>
    <tbody>
      @foreach($visits as $v)
        <tr class="border-t border-gray-100"><td class="px-4 py-3">{{ $v->visit_date->format('d M Y h:i A') }}</td><td>{{ $v->lead->client_name ?? '—' }}</td><td>{{ $v->property->name ?? '—' }}</td><td>{{ $v->agent->name ?? '—' }}</td><td><span class="badge bg-{{ $v->status==='completed'?'green':($v->status==='cancelled'?'red':'amber') }}-100 text-{{ $v->status==='completed'?'green':($v->status==='cancelled'?'red':'amber') }}-700">{{ $v->status }}</span></td></tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $visits->links() }}</div>
@endsection
