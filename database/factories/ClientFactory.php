<?php

namespace Database\Factories;

use App\Entities\Branch;
use App\Entities\Client;
use App\Entities\CorporateClient;
use App\Entities\Country;
use App\Entities\GroupClient;
use App\Entities\IndividualClient;
use App\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition()
    {
        $relationshipManager = User::factory()->create();
        $country = Country::factory()->create();

        return [
            'email'                => $this->faker->unique()->safeEmail,
            'nationality'          => $country->alpha_2_code,
            'branch_id'            => Branch::factory()->create()->id,
            'relationship_manager' => $relationshipManager->id,
            'account_balance'      => $this->faker->numberBetween(2000, 500000),
        ];
    }

    // individual client
    public function individual()
    {
        return $this->state(function (array $attributes) {
            $individual = IndividualClient::factory()->create();

            return [
                'clientable_id'   => $individual->getKey(),
                'clientable_type' => $individual->getMorphClass(),
            ];
        });
    }

    // corporate client
    public function corporate()
    {
        return $this->state(function (array $attributes) {
            $corporate = CorporateClient::factory()->create();

            return [
                'clientable_id'   => $corporate->getKey(),
                'clientable_type' => $corporate->getMorphClass(),
            ];
        });
    }

    // group client
    public function group()
    {
        return $this->state(function (array $attributes) {
            $group = GroupClient::factory()->create();

            return [
                'clientable_id'   => $group->getKey(),
                'clientable_type' => $group->getMorphClass(),
            ];
        });
    }
}
