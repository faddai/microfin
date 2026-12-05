<?php

namespace Database\Factories;

use App\Entities\Loan;
use App\Entities\LoanRepayment;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanRepaymentFactory extends Factory
{
    protected $model = LoanRepayment::class;

    public function definition()
    {
        $loan = Loan::factory()->create();

        return [
            'loan_id'        => $loan->id,
            'amount'         => $this->faker->randomNumber(4),
            'payment_method' => 'cash',
            'has_been_paid'  => 0,
        ];
    }
}
