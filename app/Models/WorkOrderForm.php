<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkOrderForm extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'work_order_forms';

    protected $fillable = [
        'work_order_id',
        'form_id',
        'form_version',
        'is_required',
        'data',
        'submitted_by_id',
        'submitted_at',
        'sync',
        'remote_reference_id',
    ];

    protected $casts = [
        'data' => 'array',
        'submitted_at' => 'datetime',
    ];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(PreventiveWorkOrder::class, 'work_order_id');
    }

    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class);
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_id');
    }
}
