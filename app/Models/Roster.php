<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Roster extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'rosters';

    protected $fillable = [
        'user_id',
        'date',
        'shift_id',
        'role_id',
        'duty',
        'remote_reference_id',
        'sync',
    ];

    protected $casts = [
        'date' => 'date',
        'sync' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(ShiftTemplate::class, 'shift_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function changeRequests(): HasMany
    {
        return $this->hasMany(ShiftChangeRequest::class, 'roster_id');
    }
}
