<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Lead;
use App\Models\Deal;
use App\Models\User;
use App\Models\Activity;
use App\Models\FollowUp;
use App\Policies\LeadPolicy;
use App\Policies\DealPolicy;
use App\Policies\ActivityPolicy;
use App\Policies\FollowUpPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Lead::class => LeadPolicy::class,
        Deal::class => DealPolicy::class,
        User::class => 'App\\Policies\\UserPolicy',
        Activity::class => ActivityPolicy::class,
        FollowUp::class => FollowUpPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
