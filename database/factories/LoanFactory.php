<?php

namespace Database\Factories;

use App\Entities\Client;
use App\Entities\Loan;
use App\Entities\LoanProduct;
use App\Entities\LoanType;
use App\Entities\RepaymentPlan;
use App\Entities\Role;
use App\Entities\Tenure;
use App\Entities\User;
use App\Entities\Zone;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LoanFactory extends Factory
{
    protected $model = Loan::class;

    public function definition()
    {
        $client = Client::factory()->individual()->create();
        $tenure = Tenure::firstOrCreate(['number_of_months' => 12]);
        $loanType = LoanType::firstOrCreate(['label' => 'Personal']);
        $repaymentPlan = RepaymentPlan::whereLabel(RepaymentPlan::MONTHLY)->first();
        $zone = Zone::firstOrCreate(['name' => 'Zone 1']);
        $officer = User::factory()->create();
        $role = Role::firstOrCreate(['name' => Str::slug(Role::CREDIT_OFFICER)]);
        $officer->roles()->sync([$role->id]);

        $loanAmount = $this->faker->randomNumber(6);

        return [
            'amount'                        => $loanAmount,
            'client_id'                     => $client->id,
            'tenure_id'                     => $tenure->id,
            'loan_type_id'                  => $loanType->id,
            'repayment_plan_id'             => $repaymentPlan->id,
            'purpose'                       => $this->faker->text,
            'rate'                          => $this->faker->numberBetween(1, 9),
            'zone_id'                       => $zone->id,
            'credit_officer'                => $officer->id,
            'grace_period'                  => 0,
            'monthly_income'                => $this->faker->randomNumber(5),
            'loan_size'                     => get_loan_size($loanAmount),
            'age_group'                     => get_age_group($client->clientable->dob), // applicable to individual clients
            'start_date'                    => Carbon::today(),
            'interest_calculation_strategy' => Loan::STRAIGHT_LINE_STRATEGY,
            'status'                        => Loan::PENDING,
            'user_id'                       => User::factory()->create()->id,
        ];
    }

    // customer loans
    public function customer()
    {
        return $this->state(function (array $attributes) {
            return ['loan_product_id' => LoanProduct::whereCode(LoanProduct::CUSTOMER)->first()->id];
        });
    }

    // staff loans
    public function staff()
    {
        return $this->state(function (array $attributes) {
            return ['loan_product_id' => LoanProduct::whereCode(LoanProduct::STAFF)->first()->id];
        });
    }

    // GRZ loans
    public function grz()
    {
        return $this->state(function (array $attributes) {
            return ['loan_product_id' => LoanProduct::whereCode(LoanProduct::GRZ)->first()->id];
        });
    }

    public function approved()
    {
        return $this->state(function (array $attributes) {
            return [
                'approved_at' => Carbon::yesterday()->addWeekday(),
                'approver_id' => User::factory()->create()->id,
                'status'      => Loan::APPROVED,
            ];
        });
    }

    public function disbursed()
    {
        return $this->state(function (array $attributes) {
            return [
                'disbursed_at' => Carbon::yesterday()->addWeekday(),
                'disburser_id' => User::factory()->create()->id,
                'status'       => Loan::DISBURSED,
            ];
        });
    }
}
