<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Lead;
use App\Models\Deal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $tenants = Tenant::withCount(['users', 'leads', 'deals'])
                        ->withSum('deals', 'value')
                        ->get();
        
        $total_leads = Lead::count();
        $converted_leads = Lead::where('status', 'converted')->count();
        $lost_leads = Lead::where('status', 'lost')->count();
        
        $total_deals = Deal::count();
        $won_deals = Deal::where('stage', 'closed_won')->count();
        $lost_deals = Deal::where('stage', 'closed_lost')->count();
        $deals_value = Deal::sum('value');
        
        $leads_by_source = Lead::select('source', DB::raw('count(*) as count'))
                                ->groupBy('source')
                                ->get();
        
        $deals_by_stage = Deal::select('stage', DB::raw('count(*) as count'))
                              ->groupBy('stage')
                              ->get();
        
        $monthly_leads = Lead::select(
                                DB::raw('YEAR(created_at) as year'),
                                DB::raw('MONTH(created_at) as month'),
                                DB::raw('count(*) as count')
                            )
                            ->groupBy('year', 'month')
                            ->orderBy('year', 'desc')
                            ->orderBy('month', 'desc')
                            ->limit(12)
                            ->get();
        
        $top_performers = User::with('role')
                             ->withCount(['assignedLeads', 'ownedDeals'])
                             ->withSum('ownedDeals', 'value')
                             ->having('owned_deals_count', '>', 0)
                             ->orderBy('owned_deals_count', 'desc')
                             ->limit(10)
                             ->get();
        
        return view('admin.reports.index', compact(
            'tenants', 
            'total_leads', 
            'converted_leads', 
            'lost_leads',
            'total_deals', 
            'won_deals', 
            'lost_deals', 
            'deals_value',
            'leads_by_source',
            'deals_by_stage',
            'monthly_leads',
            'top_performers'
        ));
    }
}