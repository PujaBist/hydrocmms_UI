<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Tenant extends Model
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'client_id',
        'name',
        'admin_email',
        'subscription_start',
        'subscription_ends',
        'slug',
        'database',
        'hardware_id',
        'os',
        'mac_address',
        'cpu_id',
        'motherboard_serial',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
