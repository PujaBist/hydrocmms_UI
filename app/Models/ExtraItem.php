<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExtraItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'extra_items';

    protected $fillable = [
        'name',
        'location_id',
        'inventory_type_id',
        'description',
        'inventory_code',
        'image_url',
        'price',
        'min_stock',
        'stock',
        'stock_defective',
        'last_stocked',
        'sync',
        'remote_reference_id',
    ];

    protected $casts = [
        'last_stocked' => 'datetime',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function inventoryType(): BelongsTo
    {
        return $this->belongsTo(InventoryType::class);
    }
}
