<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;

class LeadPolicy
{
    public function view(User $user, Lead $lead)
    {
        return $user->tenant_id === $lead->tenant_id && 
               ($user->isAdmin() || $user->isManager() || $user->id === $lead->assigned_to);
    }

    public function create(User $user)
    {
        return true;
    }

    public function update(User $user, Lead $lead)
    {
        return $user->tenant_id === $lead->tenant_id && 
               ($user->isAdmin() || $user->isManager() || $user->id === $lead->assigned_to);
    }

    public function delete(User $user, Lead $lead)
    {
        return $user->tenant_id === $lead->tenant_id && 
               ($user->isAdmin() || $user->isManager());
    }
}