@extends('layouts.builder')
@section('page_title','Documents')
@section('content')
<div class="card overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-gray-50 text-left text-xs text-gray-600 uppercase"><tr><th class="px-4 py-3">File</th><th>Type</th><th>Lead/Booking</th><th>Uploaded By</th><th>Date</th></tr></thead>
    <tbody>
      @foreach($documents as $d)
        <tr class="border-t border-gray-100"><td class="px-4 py-3"><a href="/storage/{{ $d->file_path }}" class="text-purple-600 hover:underline" target="_blank">{{ $d->file_name }}</a></td><td class="uppercase text-xs">{{ $d->type }}</td><td>{{ $d->lead->client_name ?? ($d->booking->booking_number ?? '—') }}</td><td>{{ $d->uploader->name ?? '—' }}</td><td>{{ $d->created_at->format('d M Y') }}</td></tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $documents->links() }}</div>
@endsection
