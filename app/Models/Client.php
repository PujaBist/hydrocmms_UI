<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

class Client extends Model
{
    // use HasDatabase;

    protected $fillable = [
        'name',
        'admin_email',
        // 'id' is auto managed
    ];

    public function subtenants()
    {
        return $this->hasMany(Tenant::class);
    }
}
