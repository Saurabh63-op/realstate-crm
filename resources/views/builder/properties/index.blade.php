@extends('layouts.builder')
@section('page_title', 'Real Estate Portfolio')
@section('page_subtitle', 'Projects, inventory and buyer interest')
@section('content')

<div class="space-y-6">
    <form class="card card-flat p-3 flex flex-col sm:flex-row gap-3">
        <div class="flex-1 relative">
            <svg class="w-[18px] h-[18px] absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search projects by name or location..." class="input pl-10">
        </div>
        <div class="flex gap-2">
            <button class="btn btn-outline">Search</button>
            <a href="{{ route('builder.properties.create') }}" class="btn btn-builder">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Property
            </a>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($properties as $p)
            <div class="property-card flex flex-col">
                <div class="property-image-container">
                    @if($p->featuredImage)
                        <img src="{{ asset('storage/' . $p->featuredImage->image_path) }}" alt="{{ $p->name }}">
                    @else
                        <div class="property-image-placeholder">{{ substr($p->name, 0, 1) }}</div>
                    @endif

                    <div class="property-status-badge">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/90 backdrop-blur text-gray-900 shadow-sm">{{ $p->status }}</span>
                    </div>

                    <div class="property-price-tag">{{ $p->price_range ?: 'Price on request' }}</div>
                </div>

                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="text-[17px] font-bold text-gray-900 leading-snug">{{ $p->name }}</h3>
                    <div class="flex items-center gap-1.5 text-xs text-gray-500 mt-1">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $p->location }}
                    </div>

                    <div class="flex gap-2 mt-4">
                        <span class="pill">{{ $p->units_count }} units</span>
                        <span class="pill">{{ $p->leads_count }} leads</span>
                    </div>

                    <div class="flex gap-2 mt-5 pt-4 border-t border-gray-100">
                        <a href="{{ route('builder.properties.show', $p) }}" class="btn btn-builder flex-1">Manage inventory</a>
                        <a href="{{ route('builder.properties.edit', $p) }}" class="btn btn-outline" aria-label="Edit {{ $p->name }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full card card-flat py-16 text-center">
                <p class="text-sm text-gray-500">No projects found.</p>
            </div>
        @endforelse
    </div>

    <div>{{ $properties->withQueryString()->links() }}</div>
</div>

@endsection
