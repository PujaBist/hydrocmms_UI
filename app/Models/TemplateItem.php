<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TemplateItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'template_items';

    protected $fillable = [
        'template_id',
        'item_type',
        'item_id',
        'qty',
        'notes',
        'sync',
        'remote_reference_id',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(WorkOrderTemplate::class, 'template_id');
    }

    public function item(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'item_type', 'item_id');
    }
}
