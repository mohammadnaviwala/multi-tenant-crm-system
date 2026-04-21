<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Deal;

class DealPolicy
{
    public function view(User $user, Deal $deal)
    {
        return $user->tenant_id === $deal->tenant_id && 
               ($user->isAdmin() || $user->isManager() || $user->id === $deal->owner_id);
    }

    public function create(User $user)
    {
        return true;
    }

    public function update(User $user, Deal $deal)
    {
        return $user->tenant_id === $deal->tenant_id && 
               ($user->isAdmin() || $user->isManager() || $user->id === $deal->owner_id);
    }

    public function delete(User $user, Deal $deal)
    {
        return $user->tenant_id === $deal->tenant_id && 
               ($user->isAdmin() || $user->isManager());
    }
}