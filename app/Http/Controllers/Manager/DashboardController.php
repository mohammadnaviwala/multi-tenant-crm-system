<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Lead;
use App\Models\Deal;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $tenant_id = Auth::user()->tenant_id;
        
        $stats = [
            'total_team_members' => User::where('tenant_id', $tenant_id)
                                       ->whereIn('role_id', function($query) {
                                           $query->select('id')
                                                 ->from('roles')
                                                 ->whereIn('slug', ['manager', 'sales']);
                                       })->count(),
            'total_leads' => Lead::where('tenant_id', $tenant_id)->count(),
            'assigned_leads' => Lead::where('tenant_id', $tenant_id)
                                   ->whereNotNull('assigned_to')
                                   ->count(),
            'total_deals' => Deal::where('tenant_id', $tenant_id)->count(),
            'deals_value' => Deal::where('tenant_id', $tenant_id)->sum('value'),
            'activities_today' => Activity::where('tenant_id', $tenant_id)
                                         ->whereDate('due_date', today())
                                         ->count(),
        ];
        
        $team_performance = User::with('role')
                               ->where('tenant_id', $tenant_id)
                               ->withCount(['assignedLeads', 'ownedDeals'])
                               ->withSum('ownedDeals', 'value')
                               ->get();
        
        $recent_activities = Activity::with('assignedTo', 'lead', 'deal')
                                    ->where('tenant_id', $tenant_id)
                                    ->latest()
                                    ->limit(10)
                                    ->get();
        
        $leads_by_status = Lead::where('tenant_id', $tenant_id)
                               ->select('status', DB::raw('count(*) as count'))
                               ->groupBy('status')
                               ->get();
        
        return view('manager.dashboard', compact('stats', 'team_performance', 
                                                'recent_activities', 'leads_by_status'));
    }
}
