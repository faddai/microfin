<?php

namespace Database\Factories;

use App\Entities\Collateral;
use Illuminate\Database\Eloquent\Factories\Factory;

class CollateralFactory extends Factory
{
    protected $model = Collateral::class;

    public function definition()
    {
        return [
            'label'        => $this->faker->sentence(4),
            'market_value' => random_int(20000, 500000),
            'loan_id'      => '',
        ];
    }
}
