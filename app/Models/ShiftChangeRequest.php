<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShiftChangeRequest extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'PENDING';
    public const STATUS_APPROVED = 'APPROVED';
    public const STATUS_REJECTED = 'REJECTED';

    protected $table = 'shift_change_requests';

    protected $fillable = [
        'requester_id',
        'roster_id',
        'target_shift_id',
        'swap_with_roster_id',
        'reason',
        'status',
        'admin_comment',
        'remote_reference_id',
        'sync',
    ];

    protected $casts = [
        'sync' => 'boolean',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function roster(): BelongsTo
    {
        return $this->belongsTo(Roster::class, 'roster_id');
    }

    public function targetShift(): BelongsTo
    {
        return $this->belongsTo(ShiftTemplate::class, 'target_shift_id');
    }

    public function swapWithRoster(): BelongsTo
    {
        return $this->belongsTo(Roster::class, 'swap_with_roster_id');
    }
}
