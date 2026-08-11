@extends('layouts.builder')
@section('page_title','All Leads')
@section('page_subtitle','Every enquiry across projects and agents')
@section('content')
<div class="space-y-5">
  <form class="card card-flat p-3 flex flex-col sm:flex-row gap-2.5">
    <div class="flex-1 relative">
      <svg class="w-[18px] h-[18px] absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input name="search" value="{{ request('search') }}" placeholder="Search by name or phone..." class="input pl-10">
    </div>
    <select name="status" class="input sm:max-w-[11rem]">
      <option value="">All status</option>
      @foreach(['new','contacted','site_visit','negotiation','booked','closed_won','closed_lost'] as $s)
        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
      @endforeach
    </select>
    <select name="agent" class="input sm:max-w-[11rem]">
      <option value="">All agents</option>
      @foreach($agents as $a)<option value="{{ $a->id }}" @selected(request('agent')==$a->id)>{{ $a->name }}</option>@endforeach
    </select>
    <button class="btn btn-builder">Filter</button>
  </form>

  <div class="card overflow-hidden">
    <div class="table-wrap">
      <table class="text-sm">
        <thead>
          <tr>
            <th>Client</th><th>Phone</th><th>Property</th><th>Agent</th><th>Source</th><th>Status</th><th>Date</th>
          </tr>
        </thead>
        <tbody>
          @forelse($leads as $l)
            <tr class="cursor-pointer" onclick="location='/builder/leads/{{ $l->id }}'">
              <td>
                <div class="flex items-center gap-2.5">
                  <div class="avatar-chip w-8 h-8 text-[11px]">{{ $l->clientInitials() }}</div>
                  <span class="font-semibold text-gray-900">{{ $l->client_name }}</span>
                </div>
              </td>
              <td class="text-gray-600 whitespace-nowrap">{{ $l->client_phone }}</td>
              <td class="text-gray-600">{{ $l->property->name ?? '—' }}</td>
              <td class="text-gray-600">{{ $l->agent->name ?? 'Unassigned' }}</td>
              <td class="text-gray-600 capitalize">{{ str_replace('_',' ',$l->source) }}</td>
              <td><span class="badge {{ $l->statusBadge() }}">{{ str_replace('_',' ',$l->status) }}</span></td>
              <td class="text-xs text-gray-500 whitespace-nowrap">{{ $l->created_at->diffForHumans() }}</td>
            </tr>
          @empty
            <tr><td colspan="7" class="py-14 text-center text-sm text-gray-500">No leads match these filters.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div>{{ $leads->withQueryString()->links() }}</div>
</div>
@endsection
