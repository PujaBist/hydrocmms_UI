<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkOrderTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'work_order_templates';

    protected $fillable = [
        'title',
        'description',
        'location_id',
        'asset_id',
        'billable',
        'schedule_start',
        'crew_size',
        'estimated_manpower_hours',
        'priority',
        'status',
        'pause_generation',
        'schedule_type',
        'schedule_interval',
        'instructions',
        'safety_measures',
        'comments',
        'sub_code',
        'first_start',
        'last_generated',
        'sync',
        'remote_reference_id',
    ];

    protected $casts = [
        'schedule_start' => 'date',
        'first_start' => 'datetime',
        'last_generated' => 'datetime',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    // Relations for Filament form repeaters / HasMany
    public function templateItems()
    {
        return $this->hasMany(\App\Models\TemplateItem::class, 'template_id');
    }

    public function templateDispatchebles()
    {
        return $this->hasMany(\App\Models\TemplateDispatcheble::class, 'template_id');
    }
}

