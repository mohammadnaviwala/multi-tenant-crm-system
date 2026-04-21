<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Activity;

class ActivityPolicy
{
    public function view(User $user, Activity $activity): bool
    {
        return $user->tenant_id === $activity->tenant_id && 
               ($user->isAdmin() || $user->isManager() || $user->id === $activity->assigned_to);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Activity $activity): bool
    {
        return $user->tenant_id === $activity->tenant_id && 
               ($user->isAdmin() || $user->isManager() || $user->id === $activity->assigned_to);
    }

    public function delete(User $user, Activity $activity): bool
    {
        return $user->tenant_id === $activity->tenant_id && 
               ($user->isAdmin() || $user->isManager());
    }
}