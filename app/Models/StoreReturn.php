<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StoreReturn extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'store_returns';

    protected $fillable = [
        'return_number',
        'description',
        'returned_by_id',
        'received_by_id',
        'status',
        'sync',
        'remote_reference_id',
    ];

    public function returnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by_id');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by_id');
    }

    public function storeReturnables(): HasMany
    {
        return $this->hasMany(\App\Models\StoreReturnable::class);
    }

    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (empty($model->returned_by_id) && auth()->check()) {
                $model->returned_by_id = auth()->id();
            }
        });
    }
}
