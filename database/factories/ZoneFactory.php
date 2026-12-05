<?php

namespace Database\Factories;

use App\Entities\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

class ZoneFactory extends Factory
{
    protected $model = Zone::class;

    public function definition()
    {
        return ['name' => $this->faker->name.' Zone'];
    }
}
