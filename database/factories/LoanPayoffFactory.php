<?php

namespace Database\Factories;

use App\Entities\LoanPayoff;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanPayoffFactory extends Factory
{
    protected $model = LoanPayoff::class;

    public function definition()
    {
        return [
            'principal' => $this->faker->randomNumber(4),
            'interest'  => $this->faker->randomNumber(4),
            'fees'      => 0,
        ];
    }
}
