<?php
namespace App\Http\Controllers\Builder;
use App\Http\Controllers\Controller;
use App\Models\SiteVisit;
use Illuminate\Http\Request;

class SiteVisitController extends Controller {
    public function index(Request $r) {
        $q = SiteVisit::with('lead','property','agent');
        if ($st=$r->get('status')) $q->where('status',$st);
        return view('builder.site_visits.index', ['visits'=>$q->latest('visit_date')->paginate(20)]);
    }
}
