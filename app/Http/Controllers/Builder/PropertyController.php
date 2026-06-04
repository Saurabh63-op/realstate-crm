<?php
namespace App\Http\Controllers\Builder;
use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller {
    public function index(Request $request) {
        $q = Property::with('builder','featuredImage')->withCount('units','leads');
        if ($s = $request->get('search')) $q->where('name','like',"%$s%")->orWhere('location','like',"%$s%");
        if ($status = $request->get('status')) $q->where('status', $status);
        return view('builder.properties.index', ['properties' => $q->latest()->paginate(12)]);
    }
    public function create() { return view('builder.properties.create'); }
    public function store(Request $r) {
        $data = $r->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'total_units' => 'required|integer|min:0',
            'price_range' => 'nullable|string',
            'status' => 'required|in:active,inactive,sold_out',
            'amenities' => 'nullable|string',
        ]);
        $data['builder_id'] = auth()->id();
        $data['amenities'] = $r->amenities ? array_map('trim', explode(',', $r->amenities)) : [];
        Property::create($data);
        return redirect('/builder/properties')->with('success','Property created.');
    }
    public function show(Property $property) {
        $property->load('units','images','leads.agent');
        return view('builder.properties.show', compact('property'));
    }
    public function edit(Property $property) { return view('builder.properties.edit', compact('property')); }
    public function update(Request $r, Property $property) {
        $data = $r->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'total_units' => 'required|integer|min:0',
            'price_range' => 'nullable|string',
            'status' => 'required|in:active,inactive,sold_out',
            'amenities' => 'nullable|string',
        ]);
        $data['amenities'] = $r->amenities ? array_map('trim', explode(',', $r->amenities)) : [];
        $property->update($data);
        return redirect('/builder/properties')->with('success','Updated.');
    }
    public function destroy(Property $property) { $property->delete(); return back()->with('success','Deleted.'); }

    public function updateUnit(Request $r, \App\Models\Unit $unit) {
        $data = $r->validate([
            'unit_number' => 'required|string',
            'type' => 'required|string',
            'floor' => 'required|integer',
            'block' => 'nullable|string',
            'size_sqft' => 'required|integer',
            'price' => 'required|numeric',
            'features' => 'nullable|string',
        ]);
        
        $unit->update($data);
        return back()->with('success', 'Unit '.$unit->unit_number.' updated successfully.');
    }
}
