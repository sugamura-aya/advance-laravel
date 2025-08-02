<?php

namespace Database\Factories;

/** 3-8 10個のダミーデータを挿入*/
use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

class PersonFactory extends Factory
{
    /** 3-8 10個のダミーデータを挿入*/
    protected $model = Person::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'age' => $this->faker->numberBetween(1, 100)
        ];
    }
}
