<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShiftTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'shift_templates';

    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'start_date',
        'end_date',
        'is_active',
        'remote_reference_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    // ShiftTemplate has many shift requirements and rosters
    public function requirements(): HasMany
    {
        return $this->hasMany(ShiftRequirement::class, 'shift_template_id');
    }

    public function rosters(): HasMany
    {
        return $this->hasMany(Roster::class, 'shift_id');
    }
}
