<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => fake()->boolean(70) ? fake()->phoneNumber() : null,
            'email' => fake()->boolean(30) ? fake()->email() : null,
            'bio' => fake()->text(),
            'bucket' => fake()->randomElement(Student::BUCKETS),
        ];
    }
}
