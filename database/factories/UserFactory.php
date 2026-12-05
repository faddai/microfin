<?php

namespace Database\Factories;

use App\Entities\Branch;
use App\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        static $password;

        return [
            'name'           => $this->faker->name,
            'email'          => $this->faker->unique()->safeEmail,
            'password'       => $password ?: $password = bcrypt('secret'),
            'remember_token' => Str::random(10),
            'branch_id'      => Branch::factory()->create()->id,
            'is_active'      => 1,
        ];
    }
}
