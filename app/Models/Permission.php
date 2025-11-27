<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    use HasFactory;

    const PERMISSION_USER_CREATE_PRODUCT = 'user.create.product';
    const PERMISSION_USER_READ_PRODUCT = 'user.read.product';
    const PERMISSION_USER_UPDATE_PRODUCT = 'user.update.product';
    const PERMISSION_USER_DELETE_PRODUCT = 'user.delete.product';

    const PERMISSION_ADMIN_CREATE_USER = 'admin.create.user';
    const PERMISSION_ADMIN_READ_USER = 'admin.read.user';
    const PERMISSION_ADMIN_UPDATE_USER = 'admin.update.user';
    const PERMISSION_ADMIN_DELETE_USER = 'admin.delete.user';
    const PERMISSION_ADMIN_CHANGE_PASSWORD = 'admin.change.password';

    const USER_PERMISSIONS = [
        self::PERMISSION_USER_CREATE_PRODUCT => 'Create Product',
        self::PERMISSION_USER_READ_PRODUCT => 'Read Product',
        self::PERMISSION_USER_UPDATE_PRODUCT => 'Update Product',
        self::PERMISSION_USER_DELETE_PRODUCT => 'Delete Product',
    ];

    const ADMIN_PERMISSIONS = [
        self::PERMISSION_ADMIN_CREATE_USER => 'Create User',
        self::PERMISSION_ADMIN_READ_USER => 'Read User',
        self::PERMISSION_ADMIN_UPDATE_USER => 'Update User',
        self::PERMISSION_ADMIN_DELETE_USER => 'Delete User',
        self::PERMISSION_ADMIN_CHANGE_PASSWORD => 'Change Password',
    ];

    protected $fillable = [
        'name',
        'type',
        'guard_name',
        'description',
    ];
}
