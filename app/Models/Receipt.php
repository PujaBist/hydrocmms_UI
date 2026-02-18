<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receipt extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'receipt_number',
        'description',
        'bill_date',
        'bill_amount',
        'payment_method',
        'bank_name',
        'cheque_number',
        'image_path',
        'entry_by',
        'checked_by',
        'status',
        'sync',
        'remote_reference_id',
    ];

    protected $casts = [
        'bill_date' => 'date',
    ];

    /**
     * Automatically set `entry_by` to the currently authenticated user
     * when creating a receipt through the web UI.
     */
    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (empty($model->entry_by) && auth()->check()) {
                $model->entry_by = auth()->id();
            }
        });
    }

    public function entryBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entry_by');
    }

    public function checkedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }

    public function receiptables()
    {
        return $this->hasMany(\App\Models\Receiptable::class);
    }
}
