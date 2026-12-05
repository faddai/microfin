<?php

namespace Database\Factories\Accounting;

use App\Entities\Accounting\LedgerEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

class LedgerEntryFactory extends Factory
{
    protected $model = LedgerEntry::class;

    public function definition()
    {
        return [
            'ledger_id' => $this->faker->numberBetween(1, 10),
            'narration' => $this->faker->sentence,
        ];
    }
}
