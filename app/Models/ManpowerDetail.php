<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ManpowerDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'manpower_details';

    protected $fillable = [
        'work_order_id',
        'user_id',
        'start_time',
        'end_time',
        'notes',
        'sync',
        'remote_reference_id',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(PreventiveWorkOrder::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
