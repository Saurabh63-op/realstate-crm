@extends('layouts.builder')
@section('content')
<div class="card p-6 max-w-3xl">
  <h2 class="text-lg font-semibold mb-4">{{ isset($property) ? 'Edit' : 'New' }} Property</h2>
  <form method="POST" action="{{ isset($property) ? '/builder/properties/'.$property->id : '/builder/properties' }}" class="space-y-4">
    @csrf @if(isset($property)) @method('PUT') @endif
    <div class="grid grid-cols-2 gap-4">
      <div><label class="label">Name</label><input name="name" value="{{ old('name',$property->name??'') }}" class="input" required></div>
      <div><label class="label">Status</label>
        <select name="status" class="input">
          @foreach(['active','inactive','sold_out'] as $s)<option value="{{$s}}" @selected(old('status',$property->status??'active')===$s)>{{$s}}</option>@endforeach
        </select>
      </div>
      <div><label class="label">Location</label><input name="location" value="{{ old('location',$property->location??'') }}" class="input" required></div>
      <div><label class="label">Total Units</label><input type="number" name="total_units" value="{{ old('total_units',$property->total_units??0) }}" class="input" required></div>
      <div class="col-span-2"><label class="label">Address</label><input name="address" value="{{ old('address',$property->address??'') }}" class="input" required></div>
      <div><label class="label">Price Range</label><input name="price_range" value="{{ old('price_range',$property->price_range??'') }}" class="input" placeholder="₹50L - ₹1.2Cr"></div>
      <div><label class="label">Amenities (comma-sep)</label><input name="amenities" value="{{ old('amenities', isset($property)?implode(', ',$property->amenities ?? []):'') }}" class="input" placeholder="Pool, Gym, Garden"></div>
      <div class="col-span-2"><label class="label">Description</label><textarea name="description" rows="4" class="input">{{ old('description',$property->description??'') }}</textarea></div>
    </div>
    <div class="flex gap-2"><button class="btn btn-builder">Save</button><a href="/builder/properties" class="btn btn-outline">Cancel</a></div>
  </form>
</div>
@endsection
