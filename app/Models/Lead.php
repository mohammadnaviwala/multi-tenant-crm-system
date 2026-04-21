<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'company', 'position', 'status', 'source',
        'notes', 'assigned_to', 'created_by', 'tenant_id', 'score', 'converted_at'
    ];

    protected $casts = [
        'converted_at' => 'datetime',
    ];

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function deal()
    {
        return $this->hasOne(Deal::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function followups()
    {
        return $this->hasMany(FollowUp::class);
    }

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeQualified($query)
    {
        return $query->where('status', 'qualified');
    }

    public function scopeHighScore($query)
    {
        return $query->where('score', '>=', 70);
    }
}