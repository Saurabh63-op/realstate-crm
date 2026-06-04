<?php
namespace App\Http\Controllers\Agent;
use App\Http\Controllers\Controller;
use App\Models\Property;

class PropertyController extends Controller {
    public function index() {
        return view('agent.properties.index', ['properties'=>Property::where('status','active')->withCount('units')->paginate(12)]);
    }
    public function show(Property $property) {
        $property->load('units','images');
        return view('agent.properties.show', compact('property'));
    }
}
