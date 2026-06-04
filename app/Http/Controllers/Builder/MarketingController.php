<?php
namespace App\Http\Controllers\Builder;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;

class MarketingController extends Controller {
    public function index() {
        $leadsBySource = Lead::selectRaw('source, count(*) as count')
            ->groupBy('source')
            ->get();

        $stats = [
            'total_reach' => '1.2M',
            'marketing_leads' => Lead::whereIn('source', ['facebook', 'google', 'instagram'])->count(),
            'conversion_rate' => '4.8%',
            'active_campaigns' => 12
        ];

        return view('builder.marketing.index', compact('leadsBySource', 'stats'));
    }
}
