<?php

namespace Database\Factories;

use App\Models\Exercise;
use App\Models\Trainer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exercise>
 */
class ExerciseFactory extends Factory
{
    protected $model = Exercise::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'muscle_group_id' => null,
            'category' => null,
            'equipment' => null,
            'video_url' => null,
            'image_url' => null,
            'instructions' => null,
            'is_global' => true,
            'created_by_trainer_id' => null,
        ];
    }

    public function global(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_global' => true,
            'created_by_trainer_id' => null,
        ]);
    }

    public function custom(int $trainerId): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_global' => false,
            'created_by_trainer_id' => $trainerId,
        ]);
    }
}
