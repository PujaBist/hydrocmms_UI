<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryType extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'inventory_types';

    protected $fillable = [
        'type_name',
        'description',
        'parent_id',
        'min_stock',
        'type',
        'sync',
        'remote_reference_id',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(InventoryType::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(InventoryType::class, 'parent_id');
    }
}
