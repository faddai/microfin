<?php

namespace App\Entities;

use Laratrust\Models\Role as LaratrustRoleBase;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends LaratrustRoleBase
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\RoleFactory::new();
    }

    const ADMINISTRATOR = 'Administrator';
    const RELATIONSHIP_MANAGER = 'Relationship Manager';
    const BRANCH_MANAGER = 'Branch Manager';
    const CREDIT_OFFICER = 'Credit Officer';
    const SUPERVISOR = 'Supervisor';
    const CASHIER = 'Cashier';
    const ACCOUNT_MANAGER = 'Account Manager';

    protected $fillable = ['name', 'display_name', 'description'];
}
