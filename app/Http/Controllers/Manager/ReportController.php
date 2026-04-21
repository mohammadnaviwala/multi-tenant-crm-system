<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Lead;
use App\Models\Deal;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $tenant_id = auth()->user()->tenant_id;
        
        $team_members = User::where('tenant_id', $tenant_id)
                            ->where('role_id', function($query) {
                                $query->select('id')
                                      ->from('roles')
                                      ->where('slug', 'sales');
                            })
                            ->withCount(['assignedLeads', 'ownedDeals'])
                            ->withSum('ownedDeals', 'value')
                            ->get();
        
        $total_leads = Lead::where('tenant_id', $tenant_id)->count();
        $converted_leads = Lead::where('tenant_id', $tenant_id)
                               ->where('status', 'converted')
                               ->count();
        $lost_leads = Lead::where('tenant_id', $tenant_id)
                          ->where('status', 'lost')
                          ->count();
        
        $total_deals = Deal::where('tenant_id', $tenant_id)->count();
        $won_deals = Deal::where('tenant_id', $tenant_id)
                         ->where('stage', 'closed_won')
                         ->count();
        $deals_value = Deal::where('tenant_id', $tenant_id)->sum('value');
        
        $activities_by_type = Activity::where('tenant_id', $tenant_id)
                                      ->select('type', DB::raw('count(*) as count'))
                                      ->groupBy('type')
                                      ->get();
        
        $weekly_activities = Activity::where('tenant_id', $tenant_id)
                                     ->where('created_at', '>=', now()->subDays(7))
                                     ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
                                     ->groupBy('date')
                                     ->get();
        
        return view('manager.reports.index', compact('team_members', 'total_leads', 
                                                     'converted_leads', 'lost_leads', 
                                                     'total_deals', 'won_deals', 
                                                     'deals_value', 'activities_by_type',
                                                     'weekly_activities'));
    }

    public function teamPerformance(Request $request)
    {
        $tenant_id = auth()->user()->tenant_id;
        
        $start_date = $request->get('start_date', now()->startOfMonth());
        $end_date = $request->get('end_date', now()->endOfMonth());
        
        $performance = User::where('tenant_id', $tenant_id)
                           ->where('role_id', function($query) {
                               $query->select('id')
                                     ->from('roles')
                                     ->where('slug', 'sales');
                           })
                           ->withCount(['assignedLeads' => function($query) use ($start_date, $end_date) {
                               $query->whereBetween('created_at', [$start_date, $end_date]);
                           }])
                           ->withCount(['ownedDeals' => function($query) use ($start_date, $end_date) {
                               $query->whereBetween('created_at', [$start_date, $end_date]);
                           }])
                           ->withSum(['ownedDeals' => function($query) use ($start_date, $end_date) {
                               $query->whereBetween('created_at', [$start_date, $end_date]);
                           }], 'value')
                           ->get();
        
        return view('manager.reports.team-performance', compact('performance', 'start_date', 'end_date'));
    }
}