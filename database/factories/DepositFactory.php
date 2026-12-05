<?php

namespace Database\Factories;

use App\Entities\Accounting\LedgerCategory;
use App\Entities\Client;
use App\Entities\Deposit;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepositFactory extends Factory
{
    protected $model = Deposit::class;

    public function definition()
    {
        $client = Client::factory()->individual()->create();
        $bankLedgers = LedgerCategory::getBankOrCashLedgers();

        return [
            'amount'    => $this->faker->numberBetween(3000, 10000),
            'client_id' => $client->id,
            'ledger_id' => $bankLedgers->get(array_rand($bankLedgers->toArray()))->id,
            'narration' => $this->faker->text(15),
        ];
    }
}
