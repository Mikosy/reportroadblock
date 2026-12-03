<?php

namespace App\Models;

use App\Enums\CaseStatus;
use App\Enums\Priority;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoadblockCase extends Model
{
    protected $table = 'cases';

    protected $fillable = [
        'case_number', 'intake_id', 'case_type', 'status', 'priority', 'state_id', 'lga_id',
        'office_id', 'assigned_to', 'opened_at', 'sla_due_at', 'resolved_at',
        'resolution_note', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => CaseStatus::class,
            'priority' => Priority::class,
            'opened_at' => 'datetime',
            'sla_due_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->whereIn('status', CaseStatus::active());
    }

    public function scopeBreached(Builder $q): Builder
    {
        return $q->active()->where('sla_due_at', '<', now());
    }

    public function intake(): BelongsTo
    {
        return $this->belongsTo(Intake::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function lga(): BelongsTo
    {
        return $this->belongsTo(Lga::class);
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function communications(): HasMany
    {
        return $this->hasMany(Communication::class, 'case_id');
    }

}