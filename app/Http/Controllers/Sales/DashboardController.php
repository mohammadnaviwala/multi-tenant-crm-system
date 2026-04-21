<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Deal;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user_id = Auth::id();
        
        $stats = [
            'total_leads' => Lead::where('assigned_to', $user_id)->count(),
            'new_leads' => Lead::where('assigned_to', $user_id)
                               ->where('status', 'new')
                               ->count(),
            'qualified_leads' => Lead::where('assigned_to', $user_id)
                                     ->where('status', 'qualified')
                                     ->count(),
            'total_deals' => Deal::where('owner_id', $user_id)->count(),
            'won_deals' => Deal::where('owner_id', $user_id)
                               ->where('stage', 'closed_won')
                               ->count(),
            'deals_value' => Deal::where('owner_id', $user_id)->sum('value'),
            'pending_activities' => Activity::where('assigned_to', $user_id)
                                            ->where('status', 'pending')
                                            ->where('due_date', '>=', now())
                                            ->count(),
            'overdue_activities' => Activity::where('assigned_to', $user_id)
                                            ->where('status', 'pending')
                                            ->where('due_date', '<', now())
                                            ->count(),
        ];
        
        $recent_leads = Lead::where('assigned_to', $user_id)
                            ->latest()
                            ->limit(5)
                            ->get();
        
        $recent_deals = Deal::where('owner_id', $user_id)
                            ->latest()
                            ->limit(5)
                            ->get();
        
        $today_activities = Activity::where('assigned_to', $user_id)
                                    ->whereDate('due_date', today())
                                    ->orderBy('due_date')
                                    ->get();
        
        $upcoming_activities = Activity::where('assigned_to', $user_id)
                                       ->where('status', 'pending')
                                       ->whereDate('due_date', '>', today())
                                       ->orderBy('due_date')
                                       ->limit(10)
                                       ->get();
        
        return view('sales.dashboard', compact('stats', 'recent_leads', 'recent_deals',
                                               'today_activities', 'upcoming_activities'));
    }
}
