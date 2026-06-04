@extends('layouts.builder')
@section('content')
<div class="card p-6 max-w-2xl">
  <h2 class="text-lg font-semibold mb-4">{{ isset($agent) ? 'Edit' : 'New' }} Agent</h2>
  <form method="POST" action="{{ isset($agent) ? '/builder/agents/'.$agent->id : '/builder/agents' }}" class="space-y-4">
    @csrf @if(isset($agent)) @method('PUT') @endif
    <div class="grid grid-cols-2 gap-4">
      <div><label class="label">Name</label><input name="name" value="{{ old('name',$agent->name??'') }}" class="input" required></div>
      <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email',$agent->email??'') }}" class="input" required></div>
      <div><label class="label">Phone</label><input name="phone" value="{{ old('phone',$agent->phone??'') }}" class="input"></div>
      <div><label class="label">Commission %</label><input type="number" step="0.01" name="commission_rate" value="{{ old('commission_rate',$agent->commission_rate??'2.00') }}" class="input"></div>
      @if(!isset($agent))<div class="col-span-2"><label class="label">Password</label><input type="password" name="password" class="input" required></div>@endif
      @if(isset($agent))<div class="col-span-2"><label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked($agent->is_active)> Active</label></div>@endif
    </div>
    <button class="btn btn-builder">Save</button>
  </form>
</div>
@endsection
