<?php

namespace Database\Factories;

use App\Entities\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use ReflectionClass;

class RoleFactory extends Factory
{
    protected $model = Role::class;

    public function definition()
    {
        $roles = (new ReflectionClass(Role::class))->getConstants();
        unset($roles['CREATED_AT']);
        unset($roles['UPDATED_AT']);

        $roles = array_values($roles);

        $role = $roles[array_rand($roles)];

        return [
            'name'         => Str::slug($role),
            'display_name' => $role,
        ];
    }
}
