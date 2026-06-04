<?php
namespace App\Http\Controllers\Builder;
use App\Http\Controllers\Controller;
use App\Models\Commission;
use Illuminate\Http\Request;

class CommissionController extends Controller {
    public function index() {
        return view('builder.commissions.index', ['commissions'=>Commission::with('agent','booking.lead')->latest()->paginate(20)]);
    }
    public function approve(Commission $commission) {
        $commission->update(['status'=>'paid','paid_date'=>now()]);
        return back()->with('success','Commission approved.');
    }
}
