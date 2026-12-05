<?php

namespace Database\Factories\Accounting;

use App\Entities\Accounting\Ledger;
use App\Entities\Accounting\LedgerCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Setup\LedgersAndLedgerCategoriesTableSeeder;

class LedgerFactory extends Factory
{
    protected $model = Ledger::class;

    public function definition()
    {
        $categories = array_keys(LedgersAndLedgerCategoriesTableSeeder::getChartOfAccounts());

        return [
            'name'        => $this->faker->name,
            'code'        => $this->faker->randomNumber(5),
            'category_id' => LedgerCategory::firstOrCreate(['name' => $categories[array_rand($categories)]])->id,
        ];
    }
}
