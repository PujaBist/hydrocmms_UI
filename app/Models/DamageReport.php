<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DamageReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'damage_reports';

    protected $fillable = [
        'report_number',
        'description',
        'image_url',
        'reported_by_id',
        'approved_by_id',
        'status',
        'sync',
        'remote_reference_id',
    ];

    public function reportedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }

    public function damageReportables(): HasMany
    {
        return $this->hasMany(\App\Models\DamageReportable::class);
    }

    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (empty($model->reported_by_id) && auth()->check()) {
                $model->reported_by_id = auth()->id();
            }
        });
    }
}
