<?php
namespace App\Http\Controllers\Builder;

use App\Http\Controllers\Controller;
use App\Models\Lead;

class MarketingController extends Controller {
    public function index() {
        $leadsBySource = Lead::selectRaw('source, count(*) as count')
            ->groupBy('source')
            ->get();

        $marketingSources = ['facebook', 'google', 'website'];
        $marketingSources = ['facebook', 'google', 'website', 'referral', 'instagram'];
        $marketingLeadsCount = Lead::whereIn('source', $marketingSources)->count();
        $closedWonMarketingLeads = Lead::whereIn('source', $marketingSources)->whereIn('status', ['booked', 'closed_won'])->count();
        $conversionRate = $marketingLeadsCount > 0 ? number_format(($closedWonMarketingLeads / $marketingLeadsCount) * 100, 1) . '%' : '0.0%';

        $stats = [
            'total_reach' => '1.2M (Demo)',
            'marketing_leads' => $marketingLeadsCount,
            'conversion_rate' => $conversionRate,
            'active_campaigns' => '12 (Demo)'
        ];

        return view('builder.marketing.index', compact('leadsBySource', 'stats'));
    }
}
