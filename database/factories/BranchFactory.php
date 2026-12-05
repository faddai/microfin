<?php

namespace Database\Factories;

use App\Entities\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class BranchFactory extends Factory
{
    protected $model = Branch::class;

    public function definition()
    {
        $branchCodes = ['001', '002', '003'];

        return [
            'name'     => $this->faker->name,
            'code'     => $branchCodes[array_rand($branchCodes)],
            'location' => $this->faker->city,
            'status'   => random_int(0, 1),
        ];
    }
}
