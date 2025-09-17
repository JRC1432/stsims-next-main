<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ScholarsProfile>
 */
class ScholarsProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'firstname' => fake()->firstName(),
            'lastname' => fake()->lastName(),
            'middlename' => fake()->lastName(),
            'suffix' => fake()->randomElement(['', 'Jr.', 'Sr.', 'III', 'IV']),
            'sex' => fake()->randomElement(['Male', 'Female']),
            'birthday' => fake()->date(),
            'scholar_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
