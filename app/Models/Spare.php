<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Spare extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'spares';

    protected $fillable = [
        'name',
        'maker',
        'inventory_code',
        'msn_code',
        'drawing_code',
        'model_no',
        'technical_specifications',
        'description',
        'location_id',
        'inventory_type_id',
        'consumable_type',
        'price',
        'min_stock',
        'stock',
        'stock_defective',
        'unit',
        'last_stocked',
        'image_url',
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
