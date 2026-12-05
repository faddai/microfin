<?php

namespace Database\Factories;

use App\Entities\IndividualClient;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class IndividualClientFactory extends Factory
{
    protected $model = IndividualClient::class;

    public function definition()
    {
        return [
            'firstname' => $this->faker->firstName,
            'lastname'  => $this->faker->lastName,
            'gender'    => 'male',
            'dob'       => Carbon::parse('28 years ago'),
        ];
    }
}
