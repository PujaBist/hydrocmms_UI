<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Requisition extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'requisition_number',
        'description',
        'requested_by_id',
        'approved_by_id',
        'status',
        'sync',
        'remote_reference_id',
    ];

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }

    public function requisitionables(): HasMany
    {
        return $this->hasMany(Requisitionable::class);
    }

    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (empty($model->requested_by_id) && auth()->check()) {
                $model->requested_by_id = auth()->id();
            }
        });
    }
}

