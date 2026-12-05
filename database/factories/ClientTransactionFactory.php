<?php

namespace Database\Factories;

use App\Entities\Accounting\LedgerCategory;
use App\Entities\Client;
use App\Entities\ClientTransaction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientTransactionFactory extends Factory
{
    protected $model = ClientTransaction::class;

    public function definition()
    {
        $client = Client::factory()->individual()->create();

        $bankLedgers = LedgerCategory::getBankOrCashLedgers();

        return [
            'client_id'  => $client->id,
            'ledger_id'  => $bankLedgers->get(array_rand($bankLedgers->toArray()))->id,
            'narration'  => $this->faker->text(15),
            'value_date' => Carbon::now(),
        ];
    }

    public function deposit()
    {
        return $this->state(function (array $attributes) {
            return [
                'cr' => $this->faker->numberBetween(3000, 10000),
            ];
        });
    }

    public function withdrawal()
    {
        return $this->state(function (array $attributes) {
            return [
                'dr' => $this->faker->numberBetween(3000, 10000),
            ];
        });
    }
}
