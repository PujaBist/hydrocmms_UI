<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkOrderDispatcheble extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'work_order_dispatchebles';

    protected $fillable = [
        'work_order_id',
        'dispatcheble_type',
        'dispatcheble_id',
        'qty',
        'notes',
        'sync',
        'remote_reference_id',
    ];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(PreventiveWorkOrder::class);
    }

    public function dispatcheble(): MorphTo
    {
        return $this->morphTo();
    }
}
