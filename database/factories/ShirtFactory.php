<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shirt>
 */
class ShirtFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => fake()->word(),
            "type" => fake()->word(),
            "brand" => fake()->word(),
            "color" => fake()->word(),
            "size" => fake()->randomNumber(),
            "price" => fake()->randomNumber(),
            "image_url" => 'img/nb_'. rand(1, 6) .'.png', // img/nb_1.png img/nb_2.png
        ];
    }
}
