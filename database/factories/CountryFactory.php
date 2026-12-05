<?php

namespace Database\Factories;

use App\Entities\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

class CountryFactory extends Factory
{
    protected $model = Country::class;

    public function definition()
    {
        return [
            'name'         => $this->faker->country,
            'alpha_2_code' => $this->faker->countryCode,
            'alpha_3_code' => $this->faker->countryISOAlpha3,
            'nationality'  => $this->faker->country,
        ];
    }
}
