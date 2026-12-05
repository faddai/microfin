<?php

namespace Database\Factories;

use App\Entities\Tenure;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TenureFactory extends Factory
{
    protected $model = Tenure::class;

    public function definition()
    {
        $number = $this->faker->numberBetween(1, 60);

        return [
            'label'            => sprintf('%d %s', $number, Str::plural('month', $number)),
            'number_of_months' => $number,
        ];
    }
}
