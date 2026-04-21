<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\User;
use App\Models\Notification;
use App\Models\Activity;

class AssignmentService
{
    public function autoAssignLeads($tenantId)
    {
        $unassignedLeads = Lead::where('tenant_id', $tenantId)
                               ->whereNull('assigned_to')
                               ->get();
        
        $salesReps = User::where('tenant_id', $tenantId)
                         ->where('role_id', function($query) {
                             $query->select('id')
                                   ->from('roles')
                                   ->where('slug', 'sales');
                         })
                         ->get();
        
        if ($salesReps->isEmpty()) {
            return 0;
        }
        
        $assigned = 0;
        $repIndex = 0;
        
        foreach ($unassignedLeads as $lead) {
            $rep = $salesReps[$repIndex % $salesReps->count()];
            $lead->update(['assigned_to' => $rep->id]);
            $this->notifyAssignment($lead, $rep->id);
            $assigned++;
            $repIndex++;
        }
        
        return $assigned;
    }
    
    public function notifyAssignment(Lead $lead, int $userId): void
    {
        Notification::create([
            'title' => 'New Lead Assigned',
            'message' => "Lead '{$lead->name}' has been assigned to you",
            'type' => 'info',
            'user_id' => $userId,
            'tenant_id' => $lead->tenant_id,
        ]);
        
        Activity::create([
            'type' => 'note',
            'subject' => 'Lead Assignment',
            'description' => "Lead '{$lead->name}' was assigned",
            'due_date' => now(),
            'status' => 'completed',
            'completed_at' => now(),
            'lead_id' => $lead->id,
            'assigned_to' => $userId,
            'created_by' => auth()->id(),
            'tenant_id' => $lead->tenant_id,
        ]);
    }
    
    public function notifyReassignment(Lead $lead, $oldUserId, int $newUserId): void
    {
        if ($oldUserId) {
            Notification::create([
                'title' => 'Lead Reassigned',
                'message' => "Lead '{$lead->name}' has been reassigned to another representative",
                'type' => 'warning',
                'user_id' => $oldUserId,
                'tenant_id' => $lead->tenant_id,
            ]);
        }
        
        $this->notifyAssignment($lead, $newUserId);
    }
}