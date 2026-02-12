<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SystemHealthTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'system_health_templates';

    protected $fillable = [
        'name',
        'description',
        'fields',
        'version',
        'created_by_id',
    ];

    protected $casts = [
        'fields' => 'array',
    ];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}
