<?php

namespace Database\Factories;

use App\Entities\Fee;
use Illuminate\Database\Eloquent\Factories\Factory;

class FeeFactory extends Factory
{
    protected $model = Fee::class;

    public function definition()
    {
        return [
            'rate' => $this->faker->randomDigit,
            'name' => $this->faker->name,
        ];
    }

    // administration fee
    public function administration()
    {
        return $this->state(function (array $attributes) {
            return Fee::whereName(Fee::ADMINISTRATION)->first()->toArray();
        });
    }

    // arrangement fee
    public function arrangement()
    {
        return $this->state(function (array $attributes) {
            return Fee::whereName(Fee::ARRANGEMENT)->first()->toArray();
        });
    }

    // disbursement fee
    public function disbursement()
    {
        return $this->state(function (array $attributes) {
            return Fee::whereName(Fee::DISBURSEMENT)->first()->toArray();
        });
    }

    // processing fee
    public function processing()
    {
        return $this->state(function (array $attributes) {
            return Fee::whereName(Fee::PROCESSING)->first()->toArray();
        });
    }
}
