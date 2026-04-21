<?php

namespace App\Policies;

use App\Models\User;
use App\Models\FollowUp;

class FollowUpPolicy
{
    public function view(User $user, FollowUp $followUp): bool
    {
        return $user->tenant_id === $followUp->tenant_id && 
               ($user->isAdmin() || $user->isManager() || $user->id === $followUp->assigned_to);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, FollowUp $followUp): bool
    {
        return $user->tenant_id === $followUp->tenant_id && 
               ($user->isAdmin() || $user->isManager() || $user->id === $followUp->assigned_to);
    }

    public function delete(User $user, FollowUp $followUp): bool
    {
        return $user->tenant_id === $followUp->tenant_id && 
               ($user->isAdmin() || $user->isManager());
    }
}