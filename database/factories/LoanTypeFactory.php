<?php

namespace Database\Factories;

use App\Entities\LoanType;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanTypeFactory extends Factory
{
    protected $model = LoanType::class;

    public function definition()
    {
        return [
            'label' => $this->faker->name,
        ];
    }
}
