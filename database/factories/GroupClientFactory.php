<?php

namespace Database\Factories;

use App\Entities\GroupClient;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class GroupClientFactory extends Factory
{
    protected $model = GroupClient::class;

    public function definition()
    {
        return [
            'date_of_incorporation' => Carbon::parse('3 years ago'),
        ];
    }
}
