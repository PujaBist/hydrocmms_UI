<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Asset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'asset_name',
        'description',
        'location_id',
        'image_url',
        'asset_condition',
        'asset_type_id',
        'sync',
        'remote_reference_id',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function assetType(): BelongsTo
    {
        return $this->belongsTo(AssetType::class);
    }

    public function systemHealthTemplates(): BelongsToMany
    {
        return $this->belongsToMany(SystemHealthTemplate::class, 'asset_templates', 'asset_id', 'template_id');
    }
}
