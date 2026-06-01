<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trainer>
 */
class TrainerFactory extends Factory
{
    protected $model = Trainer::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => UserRole::Trainer->value]),
            'name' => fake()->name(),
            'cref' => null,
            'bio' => null,
            'instagram' => null,
            'phone' => null,
        ];
    }
}
