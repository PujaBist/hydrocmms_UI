<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CorrectiveWorkOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'corrective_work_order';

    protected $fillable = [
        'title',
        'observed_by_id',
        'fault_date',
        'priority',
        'assigned_to_id',
        'location_id',
        'sub_location_id',
        'asset_id',
        'description',
        'instruction',
        'safety_measures',
        'status',
        'sync',
        'remote_reference_id',
    ];

    protected $casts = [
        'fault_date' => 'datetime',
        'resources' => 'array',
        'forms' => 'array',
        'media' => 'array',
    ];

    // Relations
    public function observedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'observed_by_id');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function subLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'sub_location_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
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
