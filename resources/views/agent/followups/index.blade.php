@extends('layouts.agent')
@section('page_title','Follow-ups')
@section('content')
<div class="card overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-gray-50 text-left text-xs text-gray-600 uppercase"><tr><th class="px-4 py-3">Date</th><th>Lead</th><th>Type</th><th>Note</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @foreach($followups as $f)
        <tr class="border-t border-gray-100"><td class="px-4 py-3">{{ $f->followup_date->format('d M Y h:i A') }}</td><td><a href="/agent/leads/{{ $f->lead_id }}" class="text-teal-700 hover:underline">{{ $f->lead->client_name ?? '—' }}</a></td><td class="capitalize">{{ $f->type }}</td><td class="text-xs text-gray-600">{{ Str::limit($f->note,40) }}</td><td><span class="badge bg-{{ $f->is_completed?'green':'amber' }}-100 text-{{ $f->is_completed?'green':'amber' }}-700">{{ $f->is_completed?'done':'pending' }}</span></td><td>@if(!$f->is_completed)<form method="POST" action="/agent/followups/{{ $f->id }}/complete">@csrf<button class="btn btn-outline text-xs">Mark Done</button></form>@endif</td></tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $followups->links() }}</div>
@endsection
