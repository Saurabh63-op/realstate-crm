@extends('layouts.agent')
@section('page_title','New Lead')
@section('content')
<div class="card p-6 max-w-3xl">
  <form method="POST" action="/agent/leads" class="space-y-4">
    @csrf
    <div class="grid grid-cols-2 gap-4">
      <div><label class="label">Client Name</label><input name="client_name" value="{{ old('client_name') }}" class="input" required></div>
      <div><label class="label">Phone</label><input name="client_phone" value="{{ old('client_phone') }}" class="input" required></div>
      <div><label class="label">Email</label><input type="email" name="client_email" value="{{ old('client_email') }}" class="input"></div>
      <div><label class="label">Source</label>
        <select name="source" class="input">
          @foreach(['facebook','google','website','referral','walk_in','other'] as $s)<option value="{{ $s }}" @selected(old('source')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach
        </select>
      </div>
      <div><label class="label">Property Interest</label>
        <select name="property_id" class="input">
          <option value="">— Select —</option>
          @foreach($properties as $p)<option value="{{ $p->id }}" @selected(old('property_id')==$p->id)>{{ $p->name }}</option>@endforeach
        </select>
      </div>
      <div><label class="label">Budget Min (₹)</label><input type="number" name="budget_min" value="{{ old('budget_min') }}" class="input"></div>
      <div><label class="label">Budget Max (₹)</label><input type="number" name="budget_max" value="{{ old('budget_max') }}" class="input"></div>
      <div class="col-span-2"><label class="label">Requirements</label><textarea name="requirements" rows="3" class="input">{{ old('requirements') }}</textarea></div>
    </div>
    <button class="btn btn-agent">Create Lead</button>
  </form>
</div>
@endsection
