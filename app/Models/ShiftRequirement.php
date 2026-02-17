<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShiftRequirement extends Model
{
    use HasFactory;

    protected $table = 'shift_requirements';

    protected $fillable = [
        'shift_template_id',
        'role_id',
        'count',
        'sync',
        'remote_reference_id',
    ];

    protected $casts = [
        'count' => 'integer',
        'sync' => 'boolean',
    ];

    public function shiftTemplate(): BelongsTo
    {
        return $this->belongsTo(ShiftTemplate::class, 'shift_template_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
}
