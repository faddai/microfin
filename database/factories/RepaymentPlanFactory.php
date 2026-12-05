<?php

namespace Database\Factories;

use App\Entities\RepaymentPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

class RepaymentPlanFactory extends Factory
{
    protected $model = RepaymentPlan::class;

    public function definition()
    {
        $plans = [
            ['number_of_days' => 5, 'label' => RepaymentPlan::WEEKLY, 'number_of_repayments_per_month' => 4],
            ['number_of_days' => 10, 'label' => RepaymentPlan::FORTNIGHTLY, 'number_of_repayments_per_month' => 2],
            ['number_of_days' => 20, 'label' => RepaymentPlan::MONTHLY, 'number_of_repayments_per_month' => 1],
        ];

        return $plans[array_rand($plans)];
    }
}
