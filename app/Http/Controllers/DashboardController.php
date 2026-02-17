<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Campaign;
use App\Models\Client;

class DashboardController extends Controller
{
    public function index()
    {
        // KPIs
        $totalClients = Client::count();
        $newClientsThisMonth = Client::where('first_visit', '>=', now()->startOfMonth())->count();
        $returningClients = Client::where('visits', '>', 1)->count();
        $totalRevenue = Appointment::where('status', 'completed')->sum('revenue');
        $revenueThisMonth = Appointment::where('status', 'completed')->where('date', '>=', now()->startOfMonth())->sum('revenue');
        $avgClientValue = $totalClients > 0 ? Client::avg('lifetime_value') : 0;
        $totalAdSpend = Campaign::sum('spent');
        $totalConversions = Campaign::sum('conversions');
        $avgCostPerConversion = $totalConversions > 0 ? $totalAdSpend / $totalConversions : 0;
        $roas = $totalAdSpend > 0 ? $totalRevenue / $totalAdSpend : 0;

        // Client sources breakdown
        $sourceBreakdown = Client::selectRaw('source, COUNT(*) as count')
            ->groupBy('source')
            ->orderByDesc('count')
            ->get();

        // Pet type breakdown
        $petBreakdown = Client::selectRaw('pet_type, COUNT(*) as count')
            ->groupBy('pet_type')
            ->orderByDesc('count')
            ->get();

        // Service breakdown
        $serviceBreakdown = Appointment::where('status', 'completed')
            ->selectRaw('service, COUNT(*) as count, SUM(revenue) as total_revenue')
            ->groupBy('service')
            ->orderByDesc('total_revenue')
            ->get();

        // Campaigns
        $campaigns = Campaign::orderByDesc('conversions')->get();

        // Recent clients
        $recentClients = Client::latest('first_visit')->take(10)->get();

        // Monthly trend (last 3 months of appointments by week)
        $weeklyRevenue = Appointment::where('status', 'completed')
            ->where('date', '>=', now()->subMonths(3))
            ->selectRaw("strftime('%Y-%W', date) as week, SUM(revenue) as total, COUNT(*) as appointments")
            ->groupBy('week')
            ->orderBy('week')
            ->get();

        return view('dashboard', compact(
            'totalClients', 'newClientsThisMonth', 'returningClients',
            'totalRevenue', 'revenueThisMonth', 'avgClientValue',
            'totalAdSpend', 'totalConversions', 'avgCostPerConversion', 'roas',
            'sourceBreakdown', 'petBreakdown', 'serviceBreakdown',
            'campaigns', 'recentClients', 'weeklyRevenue'
        ));
    }

    public function campaigns()
    {
        $campaigns = Campaign::orderByDesc('created_at')->get();
        $totalSpent = Campaign::sum('spent');
        $totalBudget = Campaign::sum('budget');
        $totalConversions = Campaign::sum('conversions');
        $totalClicks = Campaign::sum('clicks');
        $totalImpressions = Campaign::sum('impressions');
        $avgCtr = $totalImpressions > 0 ? ($totalClicks / $totalImpressions) * 100 : 0;

        return view('campaigns', compact('campaigns', 'totalSpent', 'totalBudget', 'totalConversions', 'totalClicks', 'totalImpressions', 'avgCtr'));
    }

    public function clients()
    {
        $clients = Client::withCount('appointments')->orderByDesc('last_visit')->get();
        $totalClients = $clients->count();
        $activeClients = $clients->where('status', 'active')->count();
        $totalLtv = $clients->sum('lifetime_value');
        return view('clients', compact('clients', 'totalClients', 'activeClients', 'totalLtv'));
    }

    public function customerFlow()
    {
        // Acquisition funnel
        $impressions = Campaign::sum('impressions');
        $clicks = Campaign::sum('clicks');
        $conversions = Campaign::sum('conversions');
        $clients = Client::count();
        $returning = Client::where('visits', '>', 1)->count();

        // Source attribution
        $sourceAttribution = Client::selectRaw('source, COUNT(*) as clients, SUM(lifetime_value) as total_ltv, AVG(lifetime_value) as avg_ltv')
            ->groupBy('source')
            ->orderByDesc('total_ltv')
            ->get();

        // Campaign attribution
        $campaignAttribution = Client::whereNotNull('campaign_name')
            ->selectRaw('campaign_name, COUNT(*) as clients, SUM(lifetime_value) as total_ltv')
            ->groupBy('campaign_name')
            ->orderByDesc('total_ltv')
            ->get();

        // New vs Returning by month
        $newVsReturning = [
            'new' => Client::where('visits', 1)->count(),
            'returning' => Client::where('visits', '>', 1)->count(),
        ];

        return view('customer-flow', compact('impressions', 'clicks', 'conversions', 'clients', 'returning', 'sourceAttribution', 'campaignAttribution', 'newVsReturning'));
    }

    public function settings()
    {
        return view('settings');
    }
}
