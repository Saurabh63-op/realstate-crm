@extends('layouts.builder')
@section('page_title','Agents')
@section('content')
<div class="flex justify-between mb-4"><div></div><a href="/builder/agents/create" class="btn btn-builder">+ Add Agent</a></div>
<div class="card overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-gray-50 text-left text-xs text-gray-600 uppercase"><tr><th class="px-4 py-3">Agent</th><th>Email</th><th>Phone</th><th>Leads</th><th>Bookings</th><th>Commission %</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @foreach($agents as $a)
        <tr class="border-t border-gray-100">
          <td class="px-4 py-3 flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center text-xs font-semibold">{{ $a->initials() }}</div>
            <span class="font-medium">{{ $a->name }}</span>
          </td>
          <td>{{ $a->email }}</td><td>{{ $a->phone }}</td>
          <td>{{ $a->leads_count }}</td><td>{{ $a->bookings_count }}</td>
          <td>{{ $a->commission_rate }}%</td>
          <td><span class="badge bg-{{ $a->is_active?'green':'gray' }}-100 text-{{ $a->is_active?'green':'gray' }}-700">{{ $a->is_active?'Active':'Inactive' }}</span></td>
          <td class="pr-4"><a href="/builder/agents/{{ $a->id }}/edit" class="text-purple-600 text-xs">Edit</a></td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $agents->links() }}</div>
@endsection
