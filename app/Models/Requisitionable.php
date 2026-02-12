<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Requisitionable extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'requisitionables';

    protected $fillable = [
        'requisition_id',
        'requisitionable_type',
        'requisitionable_id',
        'qty',
        'notes',
        'sync',
        'remote_reference_id',
    ];

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(Requisition::class);
    }

    public function requisitionable(): MorphTo
    {
        return $this->morphTo();
    }
}
