<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\User;
use App\Models\Lead;
use App\Models\Deal;
use App\Models\Contact;
use App\Models\Activity;
use App\Models\Team;
class Tenant extends Model
{
    protected $fillable = [
        'name', 'subdomain', 'email', 'phone', 'address', 
        'logo', 'is_active', 'subscription_ends_at'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'subscription_ends_at' => 'datetime',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    
    public function isSubscriptionValid(): bool
    {
        
        if (!$this->subscription_ends_at) {
            return true;
        }
        
        
        return $this->subscription_ends_at->isFuture();
    }
}