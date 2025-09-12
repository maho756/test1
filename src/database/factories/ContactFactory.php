<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $last_name = $this->faker->lastName;
        $first_name = $this->faker->firstName;
        $tel1 = '090';
        $tel2 = $this->faker->numberBetween(1000, 9999);
        $tel3 = $this->faker->numberBetween(1000, 9999);

        return [
            'category_id' => Category::inRandomOrder()->first()->id,
            'last_name' => $last_name,
            'first_name' => $first_name,
            'gender' => $this->faker->numberBetween(1, 3),
            'email' => $this->faker->unique()->safeEmail,
            'tel' => "{$tel1}-{$tel2}-{$tel3}",
            'address' => $this->faker->address,
            'building' => $this->faker->secondaryAddress,
            'detail' => $this->faker->realText(100),
        ];
    }
}
