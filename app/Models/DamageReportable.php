<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DamageReportable extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'damage_reportables';

    protected $fillable = [
        'damage_report_id',
        'reportable_type',
        'reportable_id',
        'qty',
        'notes',
        'sync',
        'remote_reference_id',
    ];

    public function damageReport(): BelongsTo
    {
        return $this->belongsTo(DamageReport::class);
    }

    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }
}
