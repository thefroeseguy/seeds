<?php

namespace Database\Factories;

use App\Models\Church;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SmallGroup>
 */
class SmallGroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $grade = fake()->numberBetween(9, 12);
        $gender = fake()->randomElement(['Boys', 'Girls', 'Mixed']);

        return [
            'church_id' => Church::inRandomOrder()->value('id') ?? Church::factory(),
            'name' => "Grade {$grade} {$gender}",
            'gender' => strtolower($gender),
        ];
    }
}
