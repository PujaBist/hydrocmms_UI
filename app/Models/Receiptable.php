<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receiptable extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'receiptables';

    protected $fillable = [
        'receipt_id',
        'receiptable_type',
        'receiptable_id',
        'qty',
        'price',
        'notes',
        'sync',
        'remote_reference_id',
    ];

    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class);
    }

    public function receiptable(): MorphTo
    {
        return $this->morphTo();
    }
}
