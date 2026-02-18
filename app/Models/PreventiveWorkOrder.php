<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PreventiveWorkOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'preventive_work_order';

    protected $fillable = [
        'template_id',
        'scheduled_by',
        'assigned_to',
        'assigned_by',
        'closed_by',
        'rejected_by',
        'schedule_start_date',
        'schedule_finish_date',
        'actual_start_date',
        'technical_close_date',
        'close_date',
        'rejected_at',
        'status',
        'comments',
        'rejection_reason',
        'sync',
        'remote_reference_id',
    ];

    protected $casts = [
        'schedule_start_date' => 'datetime',
        'schedule_finish_date' => 'datetime',
        'actual_start_date' => 'datetime',
        'technical_close_date' => 'datetime',
        'close_date' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(WorkOrderTemplate::class, 'template_id');
    }

    public function scheduledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scheduled_by');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function workOrderForms(): HasMany
    {
        return $this->hasMany(WorkOrderForm::class, 'work_order_id');
    }

    public function manpowerDetails(): HasMany
    {
        return $this->hasMany(ManpowerDetail::class, 'work_order_id');
    }
}
