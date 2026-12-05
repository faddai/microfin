<?php

namespace Database\Factories;

use App\Entities\Guarantor;
use Illuminate\Database\Eloquent\Factories\Factory;

class GuarantorFactory extends Factory
{
    protected $model = Guarantor::class;

    public function definition()
    {
        return [
            'name'                => $this->faker->name,
            'work_phone'          => $this->faker->phoneNumber,
            'personal_phone'      => $this->faker->phoneNumber,
            'employer'            => $this->faker->company,
            'job_title'           => $this->faker->jobTitle,
            'years_known'         => random_int(1, 40),
            'email'               => $this->faker->safeEmail,
            'residential_address' => $this->faker->address,
        ];
    }
}
