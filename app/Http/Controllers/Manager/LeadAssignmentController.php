<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\User;
use App\Services\AssignmentService;
use Illuminate\Http\Request;

class LeadAssignmentController extends Controller
{
    protected $assignmentService;

    public function __construct(AssignmentService $assignmentService)
    {
        $this->assignmentService = $assignmentService;
    }

    public function index()
    {
        $tenant_id = auth()->user()->tenant_id;
        
        $unassigned_leads = Lead::where('tenant_id', $tenant_id)
                                ->whereNull('assigned_to')
                                ->with('createdBy')
                                ->latest()
                                ->paginate(20);
        
        $assigned_leads = Lead::where('tenant_id', $tenant_id)
                              ->whereNotNull('assigned_to')
                              ->with('assignedTo', 'createdBy')
                              ->latest()
                              ->paginate(20);
        
        $team_members = User::where('tenant_id', $tenant_id)
                            ->where('role_id', function($query) {
                                $query->select('id')
                                      ->from('roles')
                                      ->where('slug', 'sales');
                            })
                            ->get();
        
        return view('manager.lead-assignments.index', compact('unassigned_leads', 
                                                              'assigned_leads', 
                                                              'team_members'));
    }

    public function assign(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $lead = Lead::findOrFail($id);
        $lead->update(['assigned_to' => $request->user_id]);
        
        $this->assignmentService->notifyAssignment($lead, $request->user_id);
        
        return redirect()->route('manager.lead-assignments.index')
                        ->with('success', 'Lead assigned successfully');
    }

    public function bulkAssign(Request $request)
    {
        $request->validate([
            'lead_ids' => 'required|array',
            'lead_ids.*' => 'exists:leads,id',
            'user_id' => 'required|exists:users,id',
        ]);
        
        $assigned = 0;
        foreach ($request->lead_ids as $leadId) {
            $lead = Lead::find($leadId);
            if ($lead) {
                $lead->update(['assigned_to' => $request->user_id]);
                $this->assignmentService->notifyAssignment($lead, $request->user_id);
                $assigned++;
            }
        }
        
        return redirect()->route('manager.lead-assignments.index')
                        ->with('success', "{$assigned} leads assigned successfully");
    }

    public function reassign(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $lead = Lead::findOrFail($id);
        $old_assignee = $lead->assigned_to;
        $lead->update(['assigned_to' => $request->user_id]);
        
        $this->assignmentService->notifyReassignment($lead, $old_assignee, $request->user_id);
        
        return redirect()->route('manager.lead-assignments.index')
                        ->with('success', 'Lead reassigned successfully');
    }

    public function autoAssign()
    {
        $tenant_id = auth()->user()->tenant_id;
        $assigned = $this->assignmentService->autoAssignLeads($tenant_id);
        
        return redirect()->route('manager.lead-assignments.index')
                        ->with('success', "{$assigned} leads auto-assigned successfully");
    }
}