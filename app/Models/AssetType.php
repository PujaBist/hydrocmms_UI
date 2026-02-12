<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetType extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'asset_types';

    protected $fillable = [
        'type_name',
        'description',
        'parent_id',
        'sync',
        'remote_reference_id',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(AssetType::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(AssetType::class, 'parent_id');
    }
}
