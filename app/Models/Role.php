<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use HasFactory;

    const ROLE_ADMIN = 'Administrator';
    const ROLE_CASHIER = 'Cashier';
    const ROLE_HR = 'HR';


    const USER_ROLES = [self::ROLE_ADMIN, self::ROLE_CASHIER, self::ROLE_HR];


    protected $with = ['permissions'];

    protected $fillable = [
        'name',
        'type',
        'guard_name',
    ];
}
