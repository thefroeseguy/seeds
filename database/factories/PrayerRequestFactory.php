<?php

namespace Database\Factories;

use App\Models\Church;
use App\Models\SmallGroup;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PrayerRequest>
 */
class PrayerRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'user_id'        => User::factory(),
            'small_group_id' => SmallGroup::factory(),
            'church_id'      => Church::factory(),
            'content'        => fake()->realText(150),
            'visibility'     => fake()->randomElement(['leaders', 'small_group', 'youth_group']),
            'is_anonymous'   => fake()->boolean(20),
        ];
    }
}
