@extends('layouts.builder')
@section('page_title','Settings')
@section('content')
<div class="card p-6 max-w-2xl">
  <h3 class="font-semibold mb-4">Pipeline Stages</h3>
  <div class="space-y-2 text-sm">
    @foreach(['new','contacted','site_visit','negotiation','booked','closed_won','closed_lost'] as $s)
      <div class="flex justify-between p-3 bg-gray-50 rounded"><span class="capitalize">{{ str_replace('_',' ',$s) }}</span><span class="text-gray-400 text-xs">default</span></div>
    @endforeach
  </div>
  <h3 class="font-semibold mt-6 mb-4">Templates & Integrations</h3>
  <p class="text-sm text-gray-500">WhatsApp Business API and email templates can be configured via .env (WhatsApp token, mail provider).</p>
</div>
@endsection
