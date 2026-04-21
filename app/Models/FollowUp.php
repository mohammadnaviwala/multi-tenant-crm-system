<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FollowUp extends Model
{
    protected $table = 'followups';
    
    protected $fillable = [
        'lead_id',
        'assigned_to',
        'followup_date',
        'followup_time',
        'status',
        'notes',
        'priority',
        'tenant_id'
    ];

    protected $casts = [
        'followup_date' => 'date',
        'followup_time' => 'datetime',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}