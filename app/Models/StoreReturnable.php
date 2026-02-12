<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StoreReturnable extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'store_returnables';

    protected $fillable = [
        'store_return_id',
        'returnable_type',
        'returnable_id',
        'qty',
        'notes',
        'sync',
        'remote_reference_id',
    ];

    public function storeReturn(): BelongsTo
    {
        return $this->belongsTo(StoreReturn::class);
    }

    public function returnable(): MorphTo
    {
        return $this->morphTo();
    }
}
