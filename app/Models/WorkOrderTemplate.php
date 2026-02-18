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

    /**
     * Helper: create a PreventiveWorkOrder for this template if conditions are met.
     */
    protected function maybeGeneratePreventiveWorkOrder(): void
    {
        // only consider active templates and when generation is not paused
        if ($this->pause_generation || $this->status !== 'active') {
            return;
        }

        if (blank($this->schedule_start)) {
            return;
        }

        $templateDate = \Carbon\Carbon::parse($this->schedule_start)->toDateString();
        $today = \Carbon\Carbon::today()->toDateString();
        $yesterday = \Carbon\Carbon::yesterday()->toDateString();

        // Allow work order generation for templates scheduled for today or yesterday
        if ($templateDate !== $today && $templateDate !== $yesterday) {
            return;
        }

        // don't create duplicates for the same template + date
        $exists = \App\Models\PreventiveWorkOrder::where('template_id', $this->id)
            ->whereDate('schedule_start_date', $this->schedule_start)
            ->exists();

        if ($exists) {
            return;
        }

        // determine scheduled_by (prefer current user, fallback to user id 1 if present)
        $scheduledBy = auth()->id() ?? 1;
        if (!\App\Models\User::where('id', $scheduledBy)->exists()) {
            // if no valid user found, skip auto-generation
            return;
        }

        try {
            \App\Models\PreventiveWorkOrder::create([
                'template_id' => $this->id,
                'scheduled_by' => $scheduledBy,
                'schedule_start_date' => \Carbon\Carbon::parse($this->schedule_start)->startOfDay(),
                // mark as 'open' so it appears in the Open list by default
                'status' => 'open',
            ]);
        } catch (\Throwable $e) {
            // swallow errors to avoid breaking the template save operation; log for debugging
            logger()->error('Failed to auto-create PreventiveWorkOrder for template '.$this->id.': '.$e->getMessage());
        }
    }

    /**
     * Auto-generate on create and update (explicit handlers so creation via UI triggers it).
     */
    protected static function booted(): void
    {
        static::created(function (WorkOrderTemplate $template) {
            $template->maybeGeneratePreventiveWorkOrder();
        });

        static::updated(function (WorkOrderTemplate $template) {
            $template->maybeGeneratePreventiveWorkOrder();
        });
    }
}

