<?php

namespace Database\Factories;

use App\Entities\LoanProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanProductFactory extends Factory
{
    protected $model = LoanProduct::class;

    public function definition()
    {
        return [
            'description'     => $this->faker->text(50),
            'min_loan_amount' => $this->faker->numberBetween(200, 600),
            'max_loan_amount' => $this->faker->numberBetween(3000, 200000),
        ];
    }

    // Loan product for general Customers
    public function customer()
    {
        return $this->state(function (array $attributes) {
            return LoanProduct::whereCode(LoanProduct::CUSTOMER)->first()->toArray();
        });
    }

    // Loan product for Staff
    public function staff()
    {
        return $this->state(function (array $attributes) {
            return LoanProduct::whereCode(LoanProduct::STAFF)->first()->toArray();
        });
    }

    // Loan product for GRZ
    public function grz()
    {
        return $this->state(function (array $attributes) {
            return LoanProduct::whereCode(LoanProduct::GRZ)->first()->toArray();
        });
    }
}
