<?php

namespace Database\Factories;

use App\Entities\CorporateClient;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class CorporateClientFactory extends Factory
{
    protected $model = CorporateClient::class;

    public function definition()
    {
        $companyOwnershipType = trans('company_ownership_types');

        return [
            'date_of_incorporation'        => Carbon::parse('4 years ago'),
            'business_registration_number' => $this->faker->randomNumber(9),
            'company_ownership_type'       => $companyOwnershipType[array_rand($companyOwnershipType)],
        ];
    }
}
