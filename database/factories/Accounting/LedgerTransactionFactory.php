<?php

namespace Database\Factories\Accounting;

use App\Entities\Accounting\LedgerTransaction;
use App\Entities\Branch;
use App\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LedgerTransactionFactory extends Factory
{
    protected $model = LedgerTransaction::class;

    public function definition()
    {
        return [
            'uuid'      => $this->faker->uuid,
            'branch_id' => Branch::factory()->create()->id,
            'user_id'   => User::factory()->create()->id,
        ];
    }
}
