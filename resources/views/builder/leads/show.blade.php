@extends('layouts.builder')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
  <div class="lg:col-span-2 space-y-4">
    <div class="card p-6">
      <div class="flex items-start gap-4">
        <div class="w-14 h-14 rounded-full bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-lg">{{ $lead->clientInitials() }}</div>
        <div class="flex-1">
          <h2 class="text-xl font-bold">{{ $lead->client_name }}</h2>
          <p class="text-sm text-gray-500">{{ $lead->client_phone }} · {{ $lead->client_email }}</p>
          <span class="badge {{ $lead->statusBadge() }} mt-2">{{ str_replace('_',' ',$lead->status) }}</span>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-4 mt-6 text-sm">
        <div><div class="text-gray-500">Property</div><div class="font-medium">{{ $lead->property->name ?? '—' }}</div></div>
        <div><div class="text-gray-500">Source</div><div class="font-medium capitalize">{{ str_replace('_',' ',$lead->source) }}</div></div>
        <div><div class="text-gray-500">Budget</div><div class="font-medium">₹{{ number_format(($lead->budget_min??0)/100000,1) }}L - ₹{{ number_format(($lead->budget_max??0)/100000,1) }}L</div></div>
        <div><div class="text-gray-500">Agent</div><div class="font-medium">{{ $lead->agent->name ?? 'Unassigned' }}</div></div>
      </div>
      @if($lead->requirements)<div class="mt-4 p-3 bg-gray-50 rounded text-sm"><b>Requirements:</b> {{ $lead->requirements }}</div>@endif
    </div>

    <div class="card p-6">
      <h3 class="font-semibold mb-4">Activity Timeline</h3>
      <div class="space-y-4">
        @forelse($lead->activities as $act)
          <div class="flex gap-3">
            <div class="w-2 h-2 rounded-full bg-purple-500 mt-2"></div>
            <div class="flex-1">
              <div class="text-sm font-medium">{{ $act->action }}</div>
              <div class="text-xs text-gray-500">{{ $act->description }} · by {{ $act->user->name ?? '—' }} · {{ $act->created_at->diffForHumans() }}</div>
            </div>
          </div>
        @empty <div class="text-sm text-gray-500">No activity yet.</div> @endforelse
      </div>
    </div>
  </div>

  <div class="space-y-4">
    <div class="card p-5">
      <h3 class="font-semibold mb-3">Update Status</h3>
      <form method="POST" action="/builder/leads/{{ $lead->id }}/status" class="flex gap-2">
        @csrf
        <select name="status" class="input">
          @foreach(['new','contacted','site_visit','negotiation','booked','closed_won','closed_lost'] as $s)
            <option value="{{ $s }}" @selected($lead->status===$s)>{{ str_replace('_',' ',$s) }}</option>
          @endforeach
        </select>
        <button class="btn btn-builder">Save</button>
      </form>
    </div>
    <div class="card p-5">
      <h3 class="font-semibold mb-3">Follow-ups</h3>
      @forelse($lead->followups as $f)
        <div class="py-2 text-sm border-b border-gray-100 last:border-0">
          <div>{{ ucfirst($f->type) }} · {{ $f->followup_date->format('d M, h:i A') }}</div>
          @if($f->note)<div class="text-xs text-gray-500">{{ $f->note }}</div>@endif
        </div>
      @empty <div class="text-sm text-gray-500">No follow-ups.</div> @endforelse
    </div>
  </div>
</div>
@endsection
