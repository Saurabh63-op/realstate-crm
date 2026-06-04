@extends('layouts.builder')
@section('page_title','All Leads')
@section('content')
<form class="card p-4 mb-4 flex gap-2 flex-wrap">
  <input name="search" value="{{ request('search') }}" placeholder="Name or phone..." class="input max-w-xs">
  <select name="status" class="input max-w-xs">
    <option value="">All status</option>
    @foreach(['new','contacted','site_visit','negotiation','booked','closed_won','closed_lost'] as $s)
      <option value="{{ $s }}" @selected(request('status')===$s)>{{ str_replace('_',' ',$s) }}</option>
    @endforeach
  </select>
  <select name="agent" class="input max-w-xs">
    <option value="">All agents</option>
    @foreach($agents as $a)<option value="{{ $a->id }}" @selected(request('agent')==$a->id)>{{ $a->name }}</option>@endforeach
  </select>
  <button class="btn btn-builder">Filter</button>
</form>
<div class="card overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-gray-50 text-left text-xs text-gray-600 uppercase"><tr><th class="px-4 py-3">Client</th><th>Phone</th><th>Property</th><th>Agent</th><th>Source</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      @foreach($leads as $l)
        <tr class="border-t border-gray-100 hover:bg-gray-50 cursor-pointer" onclick="location='/builder/leads/{{ $l->id }}'">
          <td class="px-4 py-3 flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-700 flex items-center justify-center text-xs font-semibold">{{ $l->clientInitials() }}</div>
            <span class="font-medium">{{ $l->client_name }}</span>
          </td>
          <td>{{ $l->client_phone }}</td>
          <td>{{ $l->property->name ?? '—' }}</td>
          <td>{{ $l->agent->name ?? 'Unassigned' }}</td>
          <td class="capitalize">{{ str_replace('_',' ',$l->source) }}</td>
          <td><span class="badge {{ $l->statusBadge() }}">{{ str_replace('_',' ',$l->status) }}</span></td>
          <td class="text-xs text-gray-500">{{ $l->created_at->diffForHumans() }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $leads->withQueryString()->links() }}</div>
@endsection
