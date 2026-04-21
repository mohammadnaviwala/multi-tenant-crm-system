<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Lead;
use App\Models\Deal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tenants' => Tenant::count(),
            'active_tenants' => Tenant::where('is_active', true)->count(),
            'total_users' => User::count(),
            'total_leads' => Lead::count(),
            'total_deals' => Deal::count(),
            'deals_value' => Deal::sum('value'),
            'conversion_rate' => $this->calculateConversionRate(),
        ];

        $recent_tenants = Tenant::latest()->take(5)->get();
        $recent_users = User::with('role', 'tenant')->latest()->take(10)->get();
        
        $leads_by_status = Lead::select('status', DB::raw('count(*) as count'))
                                ->groupBy('status')
                                ->get();
        
        $deals_by_stage = Deal::select('stage', DB::raw('count(*) as count'))
                              ->groupBy('stage')
                              ->get();

        return view('admin.dashboard', compact('stats', 'recent_tenants', 'recent_users', 
                                               'leads_by_status', 'deals_by_stage'));
    }

    private function calculateConversionRate()
    {
        $totalLeads = Lead::count();
        $convertedLeads = Lead::where('status', 'converted')->count();
        
        if ($totalLeads == 0) return 0;
        
        return round(($convertedLeads / $totalLeads) * 100, 2);
    }
}