<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Deal;
use App\Models\Activity;
use App\Models\Notification;
use Illuminate\Support\Str;

class LeadService
{
    public function createLead(array $data, int $userId, ?int $tenantId = null): Lead
    {
        
        if ($tenantId === null) {
            $tenantId = auth('sanctum')->user()?->tenant_id;
        }
        
        return Lead::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'company' => $data['company'] ?? null,
            'position' => $data['position'] ?? null,
            'source' => $data['source'],
            'notes' => $data['notes'] ?? null,
            'status' => 'new',
            'assigned_to' => $userId,
            'created_by' => $userId,
            'tenant_id' => $tenantId,
            'score' => $this->calculateLeadScore($data),
        ]);
    }
    
    public function convertToDeal(Lead $lead, int $userId): Deal
    {
        $deal = Deal::create([
            'title' => "Deal for {$lead->name}",
            'description' => $lead->notes,
            'value' => 0,
            'stage' => 'prospecting',
            'probability' => 20,
            'lead_id' => $lead->id,
            'owner_id' => $lead->assigned_to,
            'created_by' => $userId,
            'tenant_id' => $lead->tenant_id,
        ]);
        
        
        $lead->update([
            'status' => 'converted',
            'converted_at' => now(),
        ]);
        
        return $deal;
    }
    
   private function calculateLeadScore(array $data): int
    {
        $score = 0;
        if (!empty($data['company'])) $score += 20;
        if (!empty($data['position'])) $score += 15;
        if (!empty($data['phone'])) $score += 10;
        if (!empty($data['notes'])) $score += 5;
        return min($score, 100);
    }

    
    private function createLeadCreatedActivity(Lead $lead, int $userId): void
    {
        Activity::create([
            'type' => 'note',
            'subject' => 'Lead Created',
            'description' => "Lead {$lead->name} was created",
            'due_date' => now(),
            'status' => 'completed',
            'completed_at' => now(),
            'lead_id' => $lead->id,
            'assigned_to' => $userId,
            'created_by' => $userId,
            'tenant_id' => $lead->tenant_id,
        ]);
    }
    
    private function createLeadConvertedActivity(Lead $lead, Deal $deal, int $userId): void
    {
        Activity::create([
            'type' => 'note',
            'subject' => 'Lead Converted to Deal',
            'description' => "Lead {$lead->name} was converted to deal #{$deal->id}",
            'due_date' => now(),
            'status' => 'completed',
            'completed_at' => now(),
            'lead_id' => $lead->id,
            'deal_id' => $deal->id,
            'assigned_to' => $userId,
            'created_by' => $userId,
            'tenant_id' => $lead->tenant_id,
        ]);
    }
}