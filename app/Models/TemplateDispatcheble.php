<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TemplateDispatcheble extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'template_dispatchebles';

    protected $fillable = [
        'template_id',
        'dispatcheble_type',
        'dispatcheble_id',
        'qty',
        'notes',
        'sync',
        'remote_reference_id',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(WorkOrderTemplate::class);
    }

    public function dispatcheble(): MorphTo
    {
        return $this->morphTo();
    }
}
